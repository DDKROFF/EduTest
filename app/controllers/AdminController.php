<?php
class AdminController {
    public function dashboard() {
        Auth::requireRole('admin');
        $db = Database::get();
        $stats = [
            'users'    => (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'students' => (int)$db->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
            'teachers' => (int)$db->query("SELECT COUNT(*) FROM users WHERE role='teacher'")->fetchColumn(),
            'groups'   => (int)$db->query("SELECT COUNT(*) FROM groups")->fetchColumn(),
            'subjects' => (int)$db->query("SELECT COUNT(*) FROM subjects")->fetchColumn(),
            'tests'    => (int)$db->query("SELECT COUNT(*) FROM tests")->fetchColumn(),
            'attempts' => (int)$db->query("SELECT COUNT(*) FROM attempts WHERE status='graded'")->fetchColumn(),
        ];

        $kpi = [
            'attempts' => $stats['attempts'],
            'students' => (int)$db->query("SELECT COUNT(DISTINCT student_id) FROM attempts WHERE status='graded'")->fetchColumn(),
            'tests'    => $stats['tests'],
            'avg_pct'  => $db->query("SELECT ROUND(AVG(CASE WHEN max_score>0 THEN score/max_score*100 END),1) FROM attempts WHERE status='graded'")->fetchColumn(),
        ];

        $rows = $db->query("SELECT score, max_score FROM attempts WHERE status='graded' AND max_score > 0")->fetchAll();
        $dist = ['excellent'=>0,'good'=>0,'satisfactory'=>0,'fail'=>0];
        foreach ($rows as $r) {
            $pct = $r['score'] / $r['max_score'] * 100;
            if ($pct >= 80)      $dist['excellent']++;
            elseif ($pct >= 60)  $dist['good']++;
            elseif ($pct >= 40)  $dist['satisfactory']++;
            else                 $dist['fail']++;
        }

        $bySubjects = $db->query("
            SELECT s.name AS subject_name, COUNT(a.id) AS attempts,
                   ROUND(AVG(CASE WHEN a.max_score>0 THEN a.score/a.max_score*100 END),1) AS avg_pct
            FROM subjects s
            LEFT JOIN tests t ON t.subject_id=s.id
            LEFT JOIN attempts a ON a.test_id=t.id AND a.status='graded'
            GROUP BY s.id
            ORDER BY avg_pct DESC
        ")->fetchAll();

        $recentAttempts = $db->query("
            SELECT u.full_name AS student_name, g.name AS group_name,
                   t.title AS test_title, a.score, a.max_score, a.finished_at
            FROM attempts a
            JOIN users u ON u.id=a.student_id
            LEFT JOIN groups g ON g.id=u.group_id
            JOIN tests t ON t.id=a.test_id
            WHERE a.status='graded'
            ORDER BY a.finished_at DESC LIMIT 5
        ")->fetchAll();

        $recentUsers = $db->query("
            SELECT u.*, g.name AS group_name
            FROM users u LEFT JOIN groups g ON g.id=u.group_id
            ORDER BY u.id DESC LIMIT 5
        ")->fetchAll();

        include __DIR__ . '/../../views/admin/dashboard.php';
    }

    private function syncTeacherSubjects(int $teacherId, array $subjectIds) {
        $db = Database::get();
        $db->prepare("UPDATE subjects SET teacher_id = NULL WHERE teacher_id = ?")->execute([$teacherId]);
        if (!empty($subjectIds)) {
            $inQuery = implode(',', array_fill(0, count($subjectIds), '?'));
            $stmt = $db->prepare("UPDATE subjects SET teacher_id = ? WHERE id IN ($inQuery)");
            $stmt->execute(array_merge([$teacherId], $subjectIds));
        }
    }

    public function users() {
        Auth::requireRole('admin');
        $db = Database::get();

        $q    = trim($_GET['q'] ?? '');
        $role = $_GET['role'] ?? '';
        $gid  = ($_GET['group_id'] ?? '') !== '' ? (int)$_GET['group_id'] : null;

        $sql = "SELECT u.*, g.name AS group_name FROM users u LEFT JOIN groups g ON g.id=u.group_id WHERE 1=1";
        $params = [];
        if ($q !== '') { $sql .= " AND (u.login LIKE ? OR u.full_name LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
        if (in_array($role, ['admin','teacher','student'], true)) { $sql .= " AND u.role = ?"; $params[] = $role; }
        if ($gid) { $sql .= " AND u.group_id = ?"; $params[] = $gid; }
        $sql .= " ORDER BY u.role, u.full_name";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $users = $stmt->fetchAll();

        $groups   = $db->query("SELECT * FROM groups ORDER BY name")->fetchAll();
        $subjects = $db->query("SELECT id, name, teacher_id FROM subjects ORDER BY name")->fetchAll();
        $teacherSubjects = [];
        foreach ($subjects as $s) if ($s['teacher_id']) $teacherSubjects[$s['teacher_id']][] = $s;

        include __DIR__ . '/../../views/admin/users.php';
    }

    public function createUser() {
        Auth::requireRole('admin'); check_csrf();
        $db = Database::get();
        $login = trim($_POST['login'] ?? '');
        $fio   = trim($_POST['full_name'] ?? '');
        $role  = $_POST['role'] ?? '';
        $gid   = ($_POST['group_id'] ?? '') !== '' ? (int)$_POST['group_id'] : null;
        $pwd   = $_POST['password'] ?? '';
        $subjectIds = isset($_POST['subject_ids']) ? array_map('intval', $_POST['subject_ids']) : [];

        if (!$login || !$fio || !in_array($role, ['teacher','student','admin'], true) || strlen($pwd) < 4) {
            flash_error('Заполните все поля корректно (пароль ≥ 4 символов)');
            redirect(url('admin/users'));
        }
        if ($role !== 'student') $gid = null;

        try {
            $stmt = $db->prepare("INSERT INTO users (login, password_hash, full_name, role, group_id, is_active) VALUES (?,?,?,?,?,1)");
            $stmt->execute([$login, password_hash($pwd, PASSWORD_DEFAULT), $fio, $role, $gid]);
            $newId = $db->lastInsertId();
            if ($role === 'teacher') $this->syncTeacherSubjects($newId, $subjectIds);
            flash_ok('Пользователь создан');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') flash_error('Логин уже занят');
            else flash_error('Ошибка БД: ' . $e->getMessage());
        }
        redirect(url('admin/users'));
    }

    public function editUser() {
        Auth::requireRole('admin'); check_csrf();
        $db = Database::get();
        $id    = (int)($_POST['id'] ?? 0);
        $login = trim($_POST['login'] ?? '');
        $fio   = trim($_POST['full_name'] ?? '');
        $role  = $_POST['role'] ?? '';
        $gid   = ($_POST['group_id'] ?? '') !== '' ? (int)$_POST['group_id'] : null;
        $subjectIds = isset($_POST['subject_ids']) ? array_map('intval', $_POST['subject_ids']) : [];

        if (!$id || !$login || !$fio || !in_array($role, ['teacher','student','admin'], true)) {
            flash_error('Заполните все поля корректно'); redirect(url('admin/users'));
        }
        if ($id === Auth::id() && $role !== 'admin') {
            flash_error('Нельзя снять с себя роль администратора'); redirect(url('admin/users'));
        }
        if ($role !== 'student') $gid = null;

        try {
            $db->prepare("UPDATE users SET login=?, full_name=?, role=?, group_id=? WHERE id=?")->execute([$login, $fio, $role, $gid, $id]);
            $this->syncTeacherSubjects($id, $role === 'teacher' ? $subjectIds : []);
            flash_ok('Пользователь обновлён');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') flash_error('Логин уже занят');
            else flash_error('Ошибка БД: ' . $e->getMessage());
        }
        redirect(url('admin/users'));
    }

    public function updateUserPassword() {
        Auth::requireRole('admin'); check_csrf();
        $id  = (int)($_POST['id'] ?? 0);
        $pwd = (string)($_POST['new_password'] ?? '');
        if (!$id || strlen($pwd) < 4) {
            flash_error('Пароль должен быть не короче 4 символов'); redirect(url('admin/users'));
        }
        Database::get()->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([password_hash($pwd, PASSWORD_DEFAULT), $id]);
        flash_ok('Пароль обновлён');
        redirect(url('admin/users'));
    }

    public function toggleUser() {
        Auth::requireRole('admin'); check_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if (!$id || $id === Auth::id()) { flash_error('Нельзя заблокировать самого себя'); redirect(url('admin/users')); }
        Database::get()->prepare("UPDATE users SET is_active = 1 - is_active WHERE id=?")->execute([$id]);
        flash_ok('Статус пользователя изменён');
        redirect(url('admin/users'));
    }

    public function deleteUser() {
        Auth::requireRole('admin'); check_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id && $id !== Auth::id()) {
            Database::get()->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
            flash_ok('Пользователь удалён');
        } else flash_error('Нельзя удалить самого себя');
        redirect(url('admin/users'));
    }

    public function uploadPhoto() {
        Auth::requireRole('admin'); check_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) { redirect(url('admin/users')); }

        if (isset($_POST['remove'])) {
            Database::get()->prepare("UPDATE users SET photo=NULL, photo_mime=NULL, photo_updated_at=UNIX_TIMESTAMP() WHERE id=?")->execute([$id]);
            flash_ok('Фото удалено');
            redirect(url('admin/users'));
        }

        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            flash_error('Файл не загружен');
            redirect(url('admin/users'));
        }
        $f = $_FILES['photo'];
        if ($f['size'] > 2 * 1024 * 1024) {
            flash_error('Размер файла не должен превышать 2 МБ');
            redirect(url('admin/users'));
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);
        $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        if (!in_array($mime, $allowed, true)) {
            flash_error('Недопустимый формат (только JPG, PNG, WEBP, GIF)');
            redirect(url('admin/users'));
        }
        $data = file_get_contents($f['tmp_name']);
        if ($data === false) {
            flash_error('Не удалось прочитать файл');
            redirect(url('admin/users'));
        }
        Database::get()->prepare("UPDATE users SET photo=?, photo_mime=?, photo_updated_at=UNIX_TIMESTAMP() WHERE id=?")
            ->execute([$data, $mime, $id]);
        flash_ok('Фото обновлено');
        redirect(url('admin/users'));
    }

    public function groups() {
        Auth::requireRole('admin');
        $db = Database::get();
        $groups = $db->query("SELECT g.*, (SELECT COUNT(*) FROM users u WHERE u.group_id=g.id) AS cnt FROM groups g ORDER BY g.name")->fetchAll();
        include __DIR__ . '/../../views/admin/groups.php';
    }
    public function createGroup() {
        Auth::requireRole('admin'); check_csrf();
        $name = trim($_POST['name'] ?? '');
        if (!$name) { flash_error('Укажите название'); redirect(url('admin/groups')); }
        try { Database::get()->prepare("INSERT INTO groups (name) VALUES (?)")->execute([$name]); flash_ok('Группа создана'); }
        catch (Exception $e) { flash_error('Группа уже существует'); }
        redirect(url('admin/groups'));
    }
    public function renameGroup() {
        Auth::requireRole('admin'); check_csrf();
        $id = (int)($_POST['id'] ?? 0); $name = trim($_POST['name'] ?? '');
        if (!$id || !$name) { flash_error('Укажите название'); redirect(url('admin/groups')); }
        try { Database::get()->prepare("UPDATE groups SET name=? WHERE id=?")->execute([$name, $id]); flash_ok('Группа переименована'); }
        catch (Exception $e) { flash_error('Название уже занято'); }
        redirect(url('admin/groups'));
    }
    public function deleteGroup() {
        Auth::requireRole('admin'); check_csrf();
        Database::get()->prepare("DELETE FROM groups WHERE id=?")->execute([(int)($_POST['id'] ?? 0)]);
        flash_ok('Группа удалена');
        redirect(url('admin/groups'));
    }
    public function viewGroup() {
        Auth::requireRole('admin');
        $id = (int)($_GET['id'] ?? 0);
        $db = Database::get();
        $g = $db->prepare("SELECT * FROM groups WHERE id=?"); $g->execute([$id]); $group = $g->fetch();
        if (!$group) redirect(url('admin/groups'));
        $stmt = $db->prepare("SELECT * FROM users WHERE group_id=? ORDER BY full_name"); $stmt->execute([$id]); $members = $stmt->fetchAll();
        $candidates = $db->prepare("SELECT * FROM users WHERE role='student' AND (group_id IS NULL OR group_id<>?) ORDER BY full_name"); $candidates->execute([$id]); $candidates = $candidates->fetchAll();
        include __DIR__ . '/../../views/admin/group_view.php';
    }
    public function addMember() {
        Auth::requireRole('admin'); check_csrf();
        $gid = (int)($_POST['group_id'] ?? 0); $uid = (int)($_POST['user_id'] ?? 0);
        if ($gid && $uid) { Database::get()->prepare("UPDATE users SET group_id=? WHERE id=? AND role='student'")->execute([$gid, $uid]); flash_ok('Участник добавлен'); }
        redirect(url('admin/groups/view', ['id' => $gid]));
    }
    public function removeMember() {
        Auth::requireRole('admin'); check_csrf();
        $gid = (int)($_POST['group_id'] ?? 0); $uid = (int)($_POST['user_id'] ?? 0);
        Database::get()->prepare("UPDATE users SET group_id=NULL WHERE id=?")->execute([$uid]);
        flash_ok('Участник убран из группы');
        redirect(url('admin/groups/view', ['id' => $gid]));
    }
    public function subjects() {
        Auth::requireRole('admin');
        $db = Database::get();
        $subjects = $db->query("SELECT s.*, u.full_name AS teacher_name FROM subjects s LEFT JOIN users u ON u.id=s.teacher_id ORDER BY s.name")->fetchAll();
        $teachers = $db->query("SELECT id, full_name FROM users WHERE role='teacher' ORDER BY full_name")->fetchAll();
        include __DIR__ . '/../../views/admin/subjects.php';
    }
    public function createSubject() {
        Auth::requireRole('admin'); check_csrf();
        $name = trim($_POST['name'] ?? ''); $tid = ($_POST['teacher_id'] ?? '') !== '' ? (int)$_POST['teacher_id'] : null;
        if (!$name) { flash_error('Укажите название'); redirect(url('admin/subjects')); }
        Database::get()->prepare("INSERT INTO subjects (name, teacher_id) VALUES (?,?)")->execute([$name, $tid]);
        flash_ok('Предмет создан'); redirect(url('admin/subjects'));
    }
    public function editSubject() {
        Auth::requireRole('admin'); check_csrf();
        $id = (int)($_POST['id'] ?? 0); $tid = ($_POST['teacher_id'] ?? '') !== '' ? (int)$_POST['teacher_id'] : null;
        if ($id) { Database::get()->prepare("UPDATE subjects SET teacher_id=? WHERE id=?")->execute([$tid, $id]); flash_ok('Преподаватель обновлён'); }
        redirect(url('admin/subjects'));
    }
    public function deleteSubject() {
        Auth::requireRole('admin'); check_csrf();
        Database::get()->prepare("DELETE FROM subjects WHERE id=?")->execute([(int)($_POST['id'] ?? 0)]);
        flash_ok('Предмет удалён'); redirect(url('admin/subjects'));
    }

    public function stats() {
        Auth::requireRole('admin');
        $db = Database::get();

        $byTests = $db->query("
            SELECT t.id, t.title, s.name AS subject_name,
                   COUNT(a.id) AS attempts,
                   ROUND(AVG(CASE WHEN a.max_score>0 THEN a.score/a.max_score*100 ELSE 0 END),1) AS avg_pct
            FROM tests t LEFT JOIN subjects s ON s.id=t.subject_id
            LEFT JOIN attempts a ON a.test_id=t.id AND a.status='graded'
            GROUP BY t.id ORDER BY avg_pct DESC, t.title
        ")->fetchAll();

        $studentQuery = trim($_GET['student_search'] ?? '');
        $studentId    = (int)($_GET['student_id'] ?? 0);
        $studentList = []; $studentStats = []; $studentInfo = null;

        if ($studentQuery !== '') {
            $stmt = $db->prepare("
                SELECT u.id, u.full_name, u.login, g.name AS group_name
                FROM users u LEFT JOIN groups g ON g.id=u.group_id
                WHERE u.role='student' AND (u.full_name LIKE ? OR u.login LIKE ?)
                ORDER BY u.full_name
            ");
            $stmt->execute(["%$studentQuery%", "%$studentQuery%"]);
            $studentList = $stmt->fetchAll();
        }
        if ($studentId) {
            $stmt = $db->prepare("SELECT u.*, g.name AS group_name FROM users u LEFT JOIN groups g ON g.id=u.group_id WHERE u.id=? AND u.role='student'");
            $stmt->execute([$studentId]); $studentInfo = $stmt->fetch();
            if ($studentInfo) {
                $stmt = $db->prepare("
                    SELECT a.id AS attempt_id, a.score, a.max_score, a.finished_at,
                           t.title AS test_title, t.allow_review, s.name AS subject_name
                    FROM attempts a JOIN tests t ON t.id=a.test_id JOIN subjects s ON s.id=t.subject_id
                    WHERE a.student_id=? AND a.status='graded' ORDER BY a.finished_at DESC
                ");
                $stmt->execute([$studentId]); $studentStats = $stmt->fetchAll();
            }
        }

        $testId  = (int)($_GET['test_id'] ?? 0);
        $groupId = (int)($_GET['group_id'] ?? 0);
        $testByGroup = [];
        if ($testId && $groupId) {
            $stmt = $db->prepare("
                SELECT a.id AS attempt_id, u.full_name, u.login, a.score, a.max_score, a.finished_at,
                       CASE WHEN a.max_score>0 THEN ROUND(a.score/a.max_score*100,1) ELSE 0 END AS pct
                FROM attempts a JOIN users u ON u.id=a.student_id
                WHERE a.test_id=? AND u.group_id=? AND a.status='graded' ORDER BY u.full_name
            ");
            $stmt->execute([$testId, $groupId]); $testByGroup = $stmt->fetchAll();
        }

        $sgSubjId  = (int)($_GET['sg_subject_id'] ?? 0);
        $sgGroupId = (int)($_GET['sg_group_id'] ?? 0);
        $subjGroup = [];
        if ($sgSubjId && $sgGroupId) {
            $stmt = $db->prepare("
                SELECT u.full_name, u.login, COUNT(DISTINCT a.id) AS attempts,
                       ROUND(AVG(CASE WHEN a.max_score>0 THEN a.score/a.max_score*100 END),1) AS avg_pct
                FROM users u
                LEFT JOIN attempts a ON a.student_id=u.id AND a.status='graded'
                LEFT JOIN tests t ON t.id=a.test_id
                WHERE u.group_id=? AND u.role='student' AND (t.subject_id=? OR t.subject_id IS NULL)
                GROUP BY u.id ORDER BY u.full_name
            ");
            $stmt->execute([$sgGroupId, $sgSubjId]); $subjGroup = $stmt->fetchAll();
        }

        $ogGroupId = (int)($_GET['og_group_id'] ?? 0);
        $groupOverall = [];
        if ($ogGroupId) {
            $stmt = $db->prepare("
                SELECT u.full_name, u.login, COUNT(DISTINCT a.id) AS attempts,
                       ROUND(AVG(CASE WHEN a.max_score>0 THEN a.score/a.max_score*100 END),1) AS avg_pct
                FROM users u LEFT JOIN attempts a ON a.student_id=u.id AND a.status='graded'
                WHERE u.group_id=? AND u.role='student' GROUP BY u.id ORDER BY u.full_name
            ");
            $stmt->execute([$ogGroupId]); $groupOverall = $stmt->fetchAll();
        }

        $topTests = $db->query("
            SELECT t.title, s.name AS subject_name, COUNT(a.id) AS attempts
            FROM tests t JOIN subjects s ON s.id=t.subject_id
            LEFT JOIN attempts a ON a.test_id=t.id AND a.status='graded'
            GROUP BY t.id ORDER BY attempts DESC, t.title LIMIT 5
        ")->fetchAll();

        $tests  = $db->query("SELECT id, title FROM tests ORDER BY title")->fetchAll();
        $groups = $db->query("SELECT id, name FROM groups ORDER BY name")->fetchAll();
        $subj   = $db->query("SELECT id, name FROM subjects ORDER BY name")->fetchAll();

        include __DIR__ . '/../../views/admin/stats.php';
    }
}