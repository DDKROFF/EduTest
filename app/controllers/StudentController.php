<?php
class StudentController {
    public function dashboard() {
        Auth::requireRole('student');
        $db = Database::get();

        $stmt = $db->prepare("SELECT u.*, g.name AS group_name FROM users u LEFT JOIN groups g ON g.id=u.group_id WHERE u.id=?");
        $stmt->execute([Auth::id()]);
        $me = $stmt->fetch();

        $subjects = $db->query("
            SELECT s.id, s.name, u.full_name AS teacher_name,
                   (SELECT COUNT(*) FROM tests t WHERE t.subject_id=s.id AND t.is_hidden=0) AS tests_count
            FROM subjects s LEFT JOIN users u ON u.id=s.teacher_id
            WHERE EXISTS (SELECT 1 FROM tests t WHERE t.subject_id=s.id AND t.is_hidden=0)
            ORDER BY s.name
        ")->fetchAll();

        $kpiStmt = $db->prepare(
            "SELECT COUNT(*) AS attempts,
                    ROUND(AVG(CASE WHEN max_score>0 THEN score/max_score*100 END),1) AS avg_pct,
                    MAX(CASE WHEN max_score>0 THEN score/max_score*100 END) AS best_pct
             FROM attempts WHERE student_id=? AND status='graded'"
        );
        $kpiStmt->execute([Auth::id()]);
        $kpi = $kpiStmt->fetch();

        include __DIR__ . '/../../views/student/dashboard.php';
    }

    public function tests() {
        Auth::requireRole('student');
        $sid = (int)($_GET['subject_id'] ?? 0);
        $db  = Database::get();
        $stmt = $db->prepare("SELECT * FROM subjects WHERE id=?");
        $stmt->execute([$sid]); $subject = $stmt->fetch();
        if (!$subject) redirect(url('student'));

        $stmt = $db->prepare("
            SELECT t.*,
              (SELECT COUNT(*) FROM questions q WHERE q.test_id=t.id) AS q_count,
              (SELECT a.id FROM attempts a WHERE a.test_id=t.id AND a.student_id=? AND a.status='graded' ORDER BY a.finished_at DESC LIMIT 1) AS last_attempt
            FROM tests t WHERE t.subject_id=? AND t.is_hidden=0 ORDER BY t.title
        ");
        $stmt->execute([Auth::id(), $sid]); $tests = $stmt->fetchAll();
        include __DIR__ . '/../../views/student/tests.php';
    }

    public function startAttempt() {
        Auth::requireRole('student'); check_csrf();
        $tid = (int)($_POST['test_id'] ?? 0);
        $db  = Database::get();
        $t = $db->prepare("SELECT * FROM tests WHERE id=? AND is_hidden=0");
        $t->execute([$tid]); $test = $t->fetch();
        if (!$test) redirect(url('student'));

        $stmt = $db->prepare("SELECT id FROM attempts WHERE test_id=? AND student_id=? AND status='in_progress' LIMIT 1");
        $stmt->execute([$tid, Auth::id()]);
        if ($existing = $stmt->fetchColumn()) redirect(url('student/attempt', ['id'=>$existing]));

        $stmt = $db->prepare("SELECT id FROM questions WHERE test_id=? ORDER BY sort_order, id");
        $stmt->execute([$tid]);
        $all = array_column($stmt->fetchAll(), 'id');
        if (!$all) { flash_error('В тесте нет вопросов'); redirect(url('student/tests', ['subject_id'=>$test['subject_id']])); }
        if ($test['use_bank'] && $test['bank_count'] > 0 && $test['bank_count'] < count($all)) {
            shuffle($all);
            $selected = array_slice($all, 0, $test['bank_count']);
        } else $selected = $all;

        $db->beginTransaction();
        try {
            $db->prepare("INSERT INTO attempts (test_id, student_id) VALUES (?,?)")->execute([$tid, Auth::id()]);
            $aid = $db->lastInsertId();
            $ins = $db->prepare("INSERT INTO attempt_questions (attempt_id, question_id, sort_order) VALUES (?,?,?)");
            foreach ($selected as $i => $qid) $ins->execute([$aid, $qid, $i]);
            $db->commit();
        } catch (Exception $e) { $db->rollBack(); throw $e; }
        redirect(url('student/attempt', ['id'=>$aid]));
    }

    public function takeAttempt() {
        Auth::requireRole('student');
        $aid = (int)($_GET['id'] ?? 0);
        $db  = Database::get();
        $stmt = $db->prepare("SELECT a.*, t.title AS test_title, t.time_limit AS time_limit FROM attempts a JOIN tests t ON t.id=a.test_id WHERE a.id=? AND a.student_id=?");
        $stmt->execute([$aid, Auth::id()]); $attempt = $stmt->fetch();
        if (!$attempt) redirect(url('student'));
        if ($attempt['status'] !== 'in_progress') redirect(url('student/results'));

        if ((int)$attempt['time_limit'] > 0) {
            $deadline = strtotime($attempt['started_at']) + (int)$attempt['time_limit'] * 60;
            if (time() > $deadline) {
                flash_error('Вышли за лимит времени. Тест автоматически отправлен.');
                $this->gradeAttempt($aid, ['q' => []]);
                redirect(url('student/results'));
            }
        }

        $q = $db->prepare("SELECT q.* FROM attempt_questions aq JOIN questions q ON q.id=aq.question_id WHERE aq.attempt_id=? ORDER BY aq.sort_order");
        $q->execute([$aid]); $questions = $q->fetchAll();
        foreach ($questions as &$qq) {
            $a = $db->prepare("SELECT * FROM answers WHERE question_id=? ORDER BY sort_order, id");
            $a->execute([$qq['id']]); $qq['answers'] = $a->fetchAll();
            if ($qq['type'] === 'matching') {
                $rights = array_map(fn($x) => $x['match_key'], $qq['answers']);
                shuffle($rights); $qq['right_options'] = $rights;
            }
        }
        unset($qq);
        include __DIR__ . '/../../views/student/attempt.php';
    }

    public function submitAttempt() {
        Auth::requireRole('student'); check_csrf();
        $aid = (int)($_POST['attempt_id'] ?? 0);
        $db  = Database::get();
        $stmt = $db->prepare("SELECT a.*, t.time_limit AS time_limit FROM attempts a JOIN tests t ON t.id=a.test_id WHERE a.id=? AND a.student_id=? AND a.status='in_progress'");
        $stmt->execute([$aid, Auth::id()]); $attempt = $stmt->fetch();
        if (!$attempt) redirect(url('student'));

        $expired = (int)$attempt['time_limit'] > 0
            && time() > strtotime($attempt['started_at']) + (int)$attempt['time_limit'] * 60;

        if ($expired) {
            flash_error('Вышли за лимит времени. Тест автоматически отправлен.');
            $this->gradeAttempt($aid, ['q' => []]);
            redirect(url('student/results'));
        }

        $result = $this->gradeAttempt($aid, $_POST);
        flash_ok('Тест отправлен. Баллы: '.round($result['score'],2).' из '.round($result['max'],2));
        redirect(url('student/results'));
    }

    private function gradeAttempt(int $aid, array $post): array {
        $db = Database::get();
        $q = $db->prepare("SELECT q.* FROM attempt_questions aq JOIN questions q ON q.id=aq.question_id WHERE aq.attempt_id=?");
        $q->execute([$aid]); $questions = $q->fetchAll();

        $totalScore = 0; $totalMax = 0;
        $db->beginTransaction();
        try {
            foreach ($questions as $question) {
                $qid = $question['id'];
                $answersStmt = $db->prepare("SELECT * FROM answers WHERE question_id=? ORDER BY id");
                $answersStmt->execute([$qid]); $allAnswers = $answersStmt->fetchAll();
                $correct = array_filter($allAnswers, fn($a) => (int)$a['is_correct'] === 1);
                $correctById = [];
                foreach ($correct as $c) $correctById[$c['id']] = $c;

                $earned = 0; $data = null;
                $in = $post['q'][$qid] ?? null;

                if ($question['type'] === 'single' || $question['type'] === 'multiple') {
                    $ids = [];
                    if ($question['type'] === 'single') { if ($in) $ids[] = (int)$in; }
                    else { if (is_array($in)) $ids = array_map('intval', $in); }
                    $data = json_encode(['answer_ids' => $ids], JSON_UNESCAPED_UNICODE);
                    foreach ($ids as $id) {
                        if (isset($correctById[$id])) $earned += (float)$correctById[$id]['points'];
                        else {
                            $wrong = null;
                            foreach ($allAnswers as $a) if ((int)$a['id'] === $id) { $wrong = $a; break; }
                            if ($wrong) $earned -= (float)$wrong['points'];
                        }
                    }
                    if ($earned < 0) $earned = 0;
                    $totalMax += array_sum(array_map(fn($c) => (float)$c['points'], $correct));
                } elseif ($question['type'] === 'matching') {
                    $pairs = is_array($in) ? $in : [];
                    $data = json_encode(['pairs' => $pairs], JSON_UNESCAPED_UNICODE);
                    foreach ($allAnswers as $a) {
                        $given = $pairs[$a['id']] ?? '';
                        if ($given !== '' && $given === $a['match_key']) $earned += (float)$a['points'];
                        $totalMax += (float)$a['points'];
                    }
                }
                $totalScore += $earned;
                $db->prepare("INSERT INTO attempt_answers (attempt_id,question_id,answer_data,points_earned) VALUES (?,?,?,?)")->execute([$aid, $qid, $data, $earned]);
            }
            $db->prepare("UPDATE attempts SET finished_at=NOW(), score=?, max_score=?, status='graded' WHERE id=?")->execute([$totalScore, $totalMax, $aid]);
            $db->commit();
        } catch (Exception $e) { $db->rollBack(); throw $e; }

        return ['score' => $totalScore, 'max' => $totalMax];
    }

    public function results() {
        Auth::requireRole('student');
        $db = Database::get();
        $stmt = $db->prepare("
            SELECT a.id, a.score, a.max_score, a.finished_at,
                   t.id AS test_id, t.title AS test_title, t.allow_review,
                   s.name AS subject_name
            FROM attempts a
            JOIN tests t ON t.id=a.test_id
            JOIN subjects s ON s.id=t.subject_id
            WHERE a.student_id=? AND a.status='graded'
            ORDER BY a.finished_at DESC
        ");
        $stmt->execute([Auth::id()]);
        $results = $stmt->fetchAll();
        include __DIR__ . '/../../views/student/results.php';
    }

    public function review() {
        if (!Auth::check()) redirect(url('login'));
        $id   = (int)($_GET['id'] ?? 0);
        $db   = Database::get();
        $me   = (int)Auth::id();
        $role = Auth::role();

        $stmt = $db->prepare("
            SELECT a.*, t.title AS test_title, t.allow_review,
                   s.name AS subject_name, s.teacher_id,
                   u.full_name AS student_name, u.login AS student_login,
                   g.name AS group_name
            FROM attempts a
            JOIN tests t ON t.id = a.test_id
            JOIN subjects s ON s.id = t.subject_id
            JOIN users u ON u.id = a.student_id
            LEFT JOIN groups g ON g.id = u.group_id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]); $attempt = $stmt->fetch();

        if (!$attempt) { http_response_code(404); die('Попытка не найдена'); }
        if ($attempt['status'] !== 'graded') { http_response_code(400); die('Попытка не завершена'); }

        $allowed = false;
        if ($role === 'admin') $allowed = true;
        elseif ($role === 'teacher' && (int)$attempt['teacher_id'] === $me) $allowed = true;
        elseif ($role === 'student' && (int)$attempt['student_id'] === $me) {
            if ((int)$attempt['allow_review'] === 1) $allowed = true;
            else { flash_error('Просмотр разбора запрещён преподавателем'); redirect(url('student/results')); }
        }

        if (!$allowed) { http_response_code(403); die('Forbidden'); }

        $q = $db->prepare("
            SELECT q.*, aq.sort_order AS q_order
            FROM attempt_questions aq
            JOIN questions q ON q.id = aq.question_id
            WHERE aq.attempt_id = ?
            ORDER BY aq.sort_order
        ");
        $q->execute([$id]); $questions = $q->fetchAll();

        foreach ($questions as &$qq) {
            $a = $db->prepare("SELECT * FROM answers WHERE question_id = ? ORDER BY sort_order, id");
            $a->execute([$qq['id']]); $qq['answers'] = $a->fetchAll();

            $aa = $db->prepare("SELECT * FROM attempt_answers WHERE attempt_id = ? AND question_id = ?");
            $aa->execute([$id, $qq['id']]); $qa = $aa->fetch();

            $qq['attempt_answer']  = $qa;
            $qq['earned']          = (float)($qa['points_earned'] ?? 0);
            $qq['student_answer']  = ($qa && $qa['answer_data']) ? json_decode($qa['answer_data'], true) : null;

            if ($qq['type'] === 'matching') {
                $qq['max_points'] = array_sum(array_map(fn($x) => (float)$x['points'], $qq['answers']));
            } else {
                $qq['max_points'] = array_sum(array_map(
                    fn($x) => (float)$x['points'],
                    array_filter($qq['answers'], fn($x) => (int)$x['is_correct'] === 1)
                ));
            }
        }
        unset($qq);

        include __DIR__ . '/../../views/shared/review.php';
    }
}