<?php
class TeacherController {
    private function ownerTest(int $id): array {
        $stmt = Database::get()->prepare("SELECT t.*, s.name AS subject_name FROM tests t JOIN subjects s ON s.id=t.subject_id WHERE t.id=?");
        $stmt->execute([$id]);
        $t = $stmt->fetch();
        if (!$t) { http_response_code(404); die('Тест не найден'); }
        return $t;
    }

    public function dashboard() {
        Auth::requireRole('teacher');
        $db = Database::get();
        $stmt = $db->prepare("
            SELECT t.*, s.name AS subject_name,
                   (SELECT COUNT(*) FROM questions q WHERE q.test_id=t.id) AS q_count,
                   (SELECT COUNT(*) FROM attempts a WHERE a.test_id=t.id AND a.status='graded') AS a_count
            FROM tests t JOIN subjects s ON s.id=t.subject_id
            WHERE s.teacher_id=? ORDER BY t.created_at DESC
        ");
        $stmt->execute([Auth::id()]);
        $tests = $stmt->fetchAll();
        $subjects = $db->prepare("SELECT * FROM subjects WHERE teacher_id=? ORDER BY name");
        $subjects->execute([Auth::id()]);
        $subjects = $subjects->fetchAll();

        // Сводка по моим тестам
        $kpiStmt = $db->prepare(
            "SELECT COUNT(DISTINCT t.id) AS tests,
                    COUNT(a.id) AS attempts,
                    ROUND(AVG(CASE WHEN a.max_score>0 THEN a.score/a.max_score*100 END),1) AS avg_pct,
                    COUNT(DISTINCT a.student_id) AS students
             FROM tests t
             LEFT JOIN attempts a ON a.test_id = t.id AND a.status='graded'
             JOIN subjects s ON s.id = t.subject_id
             WHERE s.teacher_id = ? AND t.is_hidden = 0"
        );
        $kpiStmt->execute([Auth::id()]);
        $kpi = $kpiStmt->fetch();

        include __DIR__ . '/../../views/teacher/dashboard.php';
    }

    public function createTestForm() {
        Auth::requireRole('teacher');
        $subjects = Database::get()->prepare("SELECT * FROM subjects WHERE teacher_id=? ORDER BY name");
        $subjects->execute([Auth::id()]);
        $subjects = $subjects->fetchAll();
        include __DIR__ . '/../../views/teacher/test_form.php';
    }

    public function createTest() {
        Auth::requireRole('teacher'); check_csrf();
        $db = Database::get();
        $stmt = $db->prepare("SELECT id FROM subjects WHERE id=? AND teacher_id=?");
        $stmt->execute([(int)$_POST['subject_id'], Auth::id()]);
        if (!$stmt->fetchColumn()) { flash_error('Недопустимый предмет'); redirect(url('teacher')); }
        $timeLimit = max(0, min(600, (int)($_POST['time_limit'] ?? 0)));
        $db->prepare("INSERT INTO tests (subject_id,title,description,use_bank,bank_count,is_hidden,allow_review,time_limit,created_by) VALUES (?,?,?,?,?,?,?,?,?)")
           ->execute([
               (int)$_POST['subject_id'], trim($_POST['title']), trim($_POST['description'] ?? ''),
               isset($_POST['use_bank']) ? 1 : 0, (int)($_POST['bank_count'] ?? 0),
               isset($_POST['is_hidden']) ? 1 : 0, isset($_POST['allow_review']) ? 1 : 0,
               $timeLimit,
               Auth::id()
           ]);
        flash_ok('Тест создан'); redirect(url('teacher'));
    }

    public function editTestForm() {
        Auth::requireRole('teacher');
        $test = $this->ownerTest((int)$_GET['id']);
        $subjects = Database::get()->prepare("SELECT * FROM subjects WHERE teacher_id=? ORDER BY name");
        $subjects->execute([Auth::id()]);
        $subjects = $subjects->fetchAll();
        include __DIR__ . '/../../views/teacher/test_form.php';
    }

    public function editTest() {
        Auth::requireRole('teacher'); check_csrf();
        $id = (int)$_POST['id'];
        $this->ownerTest($id);
        $timeLimit = max(0, min(600, (int)($_POST['time_limit'] ?? 0)));
        Database::get()->prepare("UPDATE tests SET title=?,description=?,use_bank=?,bank_count=?,is_hidden=?,allow_review=?,time_limit=? WHERE id=?")
            ->execute([
                trim($_POST['title']), trim($_POST['description'] ?? ''),
                isset($_POST['use_bank']) ? 1 : 0, (int)($_POST['bank_count'] ?? 0),
                isset($_POST['is_hidden']) ? 1 : 0, isset($_POST['allow_review']) ? 1 : 0, $timeLimit, $id
            ]);
        flash_ok('Тест обновлён'); redirect(url('teacher'));
    }

    public function deleteTest() {
        Auth::requireRole('teacher'); check_csrf();
        $id = (int)$_POST['id'];
        $this->ownerTest($id);
        $imgs = Database::get()->prepare("SELECT image FROM questions WHERE test_id=? AND image IS NOT NULL");
        $imgs->execute([$id]);
        foreach ($imgs->fetchAll() as $r) Upload::delete($r['image']);
        Database::get()->prepare("DELETE FROM tests WHERE id=?")->execute([$id]);
        flash_ok('Тест удалён'); redirect(url('teacher'));
    }

    public function toggleHidden() {
        Auth::requireRole('teacher'); check_csrf();
        $id = (int)$_POST['id'];
        $this->ownerTest($id);
        Database::get()->prepare("UPDATE tests SET is_hidden = 1 - is_hidden WHERE id=?")->execute([$id]);
        redirect(url('teacher'));
    }

    public function toggleReview() {
        Auth::requireRole('teacher'); check_csrf();
        $id = (int)$_POST['id'];
        $this->ownerTest($id);
        Database::get()->prepare("UPDATE tests SET allow_review = 1 - allow_review WHERE id=?")->execute([$id]);
        flash_ok('Настройка разбора обновлена');
        redirect(url('teacher'));
    }

    public function questions() {
        Auth::requireRole('teacher');
        $test = $this->ownerTest((int)($_GET['test_id'] ?? 0));
        $db = Database::get();
        $stmt = $db->prepare("SELECT * FROM questions WHERE test_id=? ORDER BY sort_order, id");
        $stmt->execute([$test['id']]);
        $questions = $stmt->fetchAll();
        foreach ($questions as &$q) {
            $a = $db->prepare("SELECT * FROM answers WHERE question_id=? ORDER BY sort_order, id");
            $a->execute([$q['id']]); $q['answers'] = $a->fetchAll();
        }
        unset($q);
        include __DIR__ . '/../../views/teacher/questions.php';
    }
    public function createQuestion() {
        Auth::requireRole('teacher'); check_csrf();
        $test = $this->ownerTest((int)$_POST['test_id']);
        $type = $_POST['type'] ?? 'single';
        if (!in_array($type, ['single','multiple','matching'], true)) $type = 'single';
        $text = trim($_POST['text'] ?? '');
        if (!$text) { flash_error('Введите текст вопроса'); redirect(url('teacher/questions', ['test_id'=>$test['id']])); }
        try { $image = Upload::image($_FILES['image'] ?? null); }
        catch (Exception $e) { flash_error($e->getMessage()); redirect(url('teacher/questions', ['test_id'=>$test['id']])); }
        $db = Database::get();
        $db->prepare("INSERT INTO questions (test_id,text,type,image,points) VALUES (?,?,?,?,?)")
           ->execute([$test['id'], $text, $type, $image, (float)($_POST['points'] ?? 1)]);
        $this->saveAnswers($db->lastInsertId(), $type, $_POST['answers'] ?? []);
        flash_ok('Вопрос добавлен'); redirect(url('teacher/questions', ['test_id'=>$test['id']]));
    }
    public function updateQuestion() {
        Auth::requireRole('teacher'); check_csrf();
        $db = Database::get();
        $qid = (int)$_POST['id'];
        $q = $db->prepare("SELECT q.*, t.id AS tid FROM questions q JOIN tests t ON t.id=q.test_id JOIN subjects s ON s.id=t.subject_id WHERE q.id=? AND s.teacher_id=?");
        $q->execute([$qid, Auth::id()]); $row = $q->fetch();
        if (!$row) { http_response_code(403); die('Forbidden'); }
        $image = $row['image'];
        try {
            $newImg = Upload::image($_FILES['image'] ?? null);
            if ($newImg) { Upload::delete($image); $image = $newImg; }
        } catch (Exception $e) { flash_error($e->getMessage()); redirect(url('teacher/questions', ['test_id'=>$row['tid']])); }
        $db->prepare("UPDATE questions SET text=?, points=?, image=? WHERE id=?")->execute([trim($_POST['text']), (float)$_POST['points'], $image, $qid]);
        flash_ok('Вопрос обновлён'); redirect(url('teacher/questions', ['test_id'=>$row['tid']]));
    }
    public function deleteQuestion() {
        Auth::requireRole('teacher'); check_csrf();
        $db = Database::get();
        $qid = (int)$_POST['id'];
        $q = $db->prepare("SELECT q.*, t.id AS tid FROM questions q JOIN tests t ON t.id=q.test_id JOIN subjects s ON s.id=t.subject_id WHERE q.id=? AND s.teacher_id=?");
        $q->execute([$qid, Auth::id()]); $row = $q->fetch();
        if ($row) { Upload::delete($row['image']); $db->prepare("DELETE FROM questions WHERE id=?")->execute([$qid]); }
        redirect(url('teacher/questions', ['test_id'=>$row['tid'] ?? 0]));
    }
    public function addAnswer() {
        Auth::requireRole('teacher'); check_csrf();
        $db = Database::get();
        $qid = (int)$_POST['question_id'];
        $q = $db->prepare("SELECT q.*, t.id AS tid FROM questions q JOIN tests t ON t.id=q.test_id JOIN subjects s ON s.id=t.subject_id WHERE q.id=? AND s.teacher_id=?");
        $q->execute([$qid, Auth::id()]); $row = $q->fetch();
        if (!$row) { http_response_code(403); die('Forbidden'); }
        if ($row['type'] === 'matching') {
            $db->prepare("INSERT INTO answers (question_id,text,match_key,is_correct,points) VALUES (?,?,?,0,?)")->execute([$qid, trim($_POST['left']), trim($_POST['right']), (float)($_POST['points'] ?? 1)]);
        } else {
            $db->prepare("INSERT INTO answers (question_id,text,is_correct,points) VALUES (?,?,?,?)")->execute([$qid, trim($_POST['text']), isset($_POST['correct']) ? 1 : 0, (float)($_POST['points'] ?? 1)]);
        }
        redirect(url('teacher/questions', ['test_id'=>$row['tid']]));
    }
    public function deleteAnswer() {
        Auth::requireRole('teacher'); check_csrf();
        $db = Database::get();
        $aid = (int)$_POST['id'];
        $a = $db->prepare("SELECT a.*, q.test_id AS tid FROM answers a JOIN questions q ON q.id=a.question_id JOIN tests t ON t.id=q.test_id JOIN subjects s ON s.id=t.subject_id WHERE a.id=? AND s.teacher_id=?");
        $a->execute([$aid, Auth::id()]); $row = $a->fetch();
        if ($row) $db->prepare("DELETE FROM answers WHERE id=?")->execute([$aid]);
        redirect(url('teacher/questions', ['test_id'=>$row['tid'] ?? 0]));
    }
    private function saveAnswers(int $qid, string $type, array $answers) {
        $db = Database::get(); $order = 0;
        foreach ($answers as $a) {
            if ($type === 'matching') {
                $l = trim($a['left'] ?? ''); $r = trim($a['right'] ?? '');
                if ($l === '' || $r === '') continue;
                $db->prepare("INSERT INTO answers (question_id,text,match_key,is_correct,points,sort_order) VALUES (?,?,?,0,?,?)")->execute([$qid, $l, $r, (float)($a['points'] ?? 1), $order++]);
            } else {
                $t = trim($a['text'] ?? '');
                if ($t === '') continue;
                $db->prepare("INSERT INTO answers (question_id,text,is_correct,points,sort_order) VALUES (?,?,?,?,?)")->execute([$qid, $t, !empty($a['correct']) ? 1 : 0, (float)($a['points'] ?? 1), $order++]);
            }
        }
    }

    public function stats() {
        Auth::requireRole('teacher');
        $db  = Database::get();
        $uid = (int)Auth::id();

        $stmt = $db->prepare("SELECT COUNT(*) FROM tests t JOIN subjects s ON s.id = t.subject_id WHERE s.teacher_id = ?");
        $stmt->execute([$uid]); $kpi = ['tests' => (int)$stmt->fetchColumn()];

        $stmt = $db->prepare("SELECT COUNT(*) FROM attempts a JOIN tests t ON t.id = a.test_id JOIN subjects s ON s.id = t.subject_id WHERE s.teacher_id = ? AND a.status = 'graded'");
        $stmt->execute([$uid]); $kpi['attempts'] = (int)$stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(DISTINCT a.student_id) FROM attempts a JOIN tests t ON t.id = a.test_id JOIN subjects s ON s.id = t.subject_id WHERE s.teacher_id = ? AND a.status = 'graded'");
        $stmt->execute([$uid]); $kpi['students'] = (int)$stmt->fetchColumn();

        $stmt = $db->prepare("SELECT ROUND(AVG(CASE WHEN a.max_score > 0 THEN a.score / a.max_score * 100 END), 1) FROM attempts a JOIN tests t ON t.id = a.test_id JOIN subjects s ON s.id = t.subject_id WHERE s.teacher_id = ? AND a.status = 'graded'");
        $stmt->execute([$uid]); $kpi['avg_pct'] = $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT a.score, a.max_score FROM attempts a JOIN tests t ON t.id = a.test_id JOIN subjects s ON s.id = t.subject_id WHERE s.teacher_id = ? AND a.status = 'graded' AND a.max_score > 0");
        $stmt->execute([$uid]); $rows = $stmt->fetchAll();
        $dist = ['excellent' => 0, 'good' => 0, 'satisfactory' => 0, 'fail' => 0];
        foreach ($rows as $r) {
            $pct = $r['score'] / $r['max_score'] * 100;
            if ($pct >= 80)      $dist['excellent']++;
            elseif ($pct >= 60)  $dist['good']++;
            elseif ($pct >= 40)  $dist['satisfactory']++;
            else                 $dist['fail']++;
        }

        $stmt = $db->prepare("
            SELECT t.id, t.title, s.name AS subject_name, t.is_hidden, t.allow_review,
                   COUNT(a.id) AS attempts,
                   ROUND(AVG(CASE WHEN a.max_score > 0 THEN a.score / a.max_score * 100 ELSE 0 END), 1) AS avg_pct
            FROM tests t JOIN subjects s ON s.id = t.subject_id
            LEFT JOIN attempts a ON a.test_id = t.id AND a.status = 'graded'
            WHERE s.teacher_id = ? GROUP BY t.id ORDER BY avg_pct DESC, t.title
        ");
        $stmt->execute([$uid]); $tests = $stmt->fetchAll();

        $tid = (int)($_GET['test_id'] ?? 0);
        $details = []; $detailsTest = null;
        if ($tid) {
            $check = $db->prepare("SELECT t.id, t.title FROM tests t JOIN subjects s ON s.id = t.subject_id WHERE t.id = ? AND s.teacher_id = ?");
            $check->execute([$tid, $uid]); $detailsTest = $check->fetch();
            if ($detailsTest) {
                $stmt = $db->prepare("
                    SELECT a.id AS attempt_id, u.full_name, g.name AS group_name,
                           a.score, a.max_score, a.finished_at,
                           CASE WHEN a.max_score > 0 THEN ROUND(a.score / a.max_score * 100, 1) ELSE 0 END AS pct
                    FROM attempts a JOIN users u ON u.id = a.student_id
                    LEFT JOIN groups g ON g.id = u.group_id
                    WHERE a.test_id = ? AND a.status = 'graded'
                    ORDER BY a.finished_at DESC, u.full_name
                ");
                $stmt->execute([$tid]); $details = $stmt->fetchAll();
            }
        }
        include __DIR__ . '/../../views/teacher/stats.php';
    }
}