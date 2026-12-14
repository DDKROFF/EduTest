<?php
session_start();
require __DIR__ . '/config/config.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/app/core/Database.php';
require __DIR__ . '/app/core/Helpers.php';
require __DIR__ . '/app/core/Auth.php';
require __DIR__ . '/app/core/Router.php';
require __DIR__ . '/app/core/Upload.php';
require __DIR__ . '/app/controllers/AuthController.php';
require __DIR__ . '/app/controllers/AdminController.php';
require __DIR__ . '/app/controllers/TeacherController.php';
require __DIR__ . '/app/controllers/StudentController.php';

$router = new Router();

$auth = new AuthController();
$router->get('home',   [$auth,'home']);
$router->get('login',  [$auth,'loginForm']);
$router->post('login', [$auth,'login']);
$router->get('logout', [$auth,'logout']);
$router->get('photo',  [$auth,'photo']);

$ad = new AdminController();
$router->get('admin',                       [$ad,'dashboard']);
$router->get('admin/users',                 [$ad,'users']);
$router->post('admin/users/create',         [$ad,'createUser']);
$router->post('admin/users/edit',           [$ad,'editUser']);
$router->post('admin/users/password',       [$ad,'updateUserPassword']);
$router->post('admin/users/toggle',         [$ad,'toggleUser']);
$router->post('admin/users/delete',         [$ad,'deleteUser']);
$router->post('admin/users/photo',          [$ad,'uploadPhoto']);
$router->get('admin/groups',                [$ad,'groups']);
$router->post('admin/groups/create',        [$ad,'createGroup']);
$router->post('admin/groups/rename',        [$ad,'renameGroup']);
$router->post('admin/groups/delete',        [$ad,'deleteGroup']);
$router->get('admin/groups/view',           [$ad,'viewGroup']);
$router->post('admin/groups/add_member',    [$ad,'addMember']);
$router->post('admin/groups/remove_member', [$ad,'removeMember']);
$router->get('admin/subjects',              [$ad,'subjects']);
$router->post('admin/subjects/create',      [$ad,'createSubject']);
$router->post('admin/subjects/edit',        [$ad,'editSubject']);
$router->post('admin/subjects/delete',      [$ad,'deleteSubject']);
$router->get('admin/stats',                 [$ad,'stats']);

$tc = new TeacherController();
$router->get('teacher',                    [$tc,'dashboard']);
$router->get('teacher/test/create',        [$tc,'createTestForm']);
$router->post('teacher/test/create',       [$tc,'createTest']);
$router->get('teacher/test/edit',          [$tc,'editTestForm']);
$router->post('teacher/test/edit',         [$tc,'editTest']);
$router->post('teacher/test/delete',       [$tc,'deleteTest']);
$router->post('teacher/test/toggle',       [$tc,'toggleHidden']);
$router->post('teacher/test/toggle_review',[$tc,'toggleReview']);
$router->get('teacher/questions',          [$tc,'questions']);
$router->post('teacher/question/create',   [$tc,'createQuestion']);
$router->post('teacher/question/update',   [$tc,'updateQuestion']);
$router->post('teacher/question/delete',   [$tc,'deleteQuestion']);
$router->post('teacher/answer/add',        [$tc,'addAnswer']);
$router->post('teacher/answer/delete',     [$tc,'deleteAnswer']);
$router->get('teacher/stats',              [$tc,'stats']);

$sc = new StudentController();
$router->get('student',                [$sc,'dashboard']);
$router->get('student/tests',          [$sc,'tests']);
$router->post('student/attempt/start', [$sc,'startAttempt']);
$router->get('student/attempt',        [$sc,'takeAttempt']);
$router->post('student/attempt/submit',[$sc,'submitAttempt']);
$router->get('student/results',        [$sc,'results']);
$router->get('attempt/review',         [$sc,'review']);

static $_timeLimitMigration = null;
if ($_timeLimitMigration === null) {
    $_timeLimitMigration = true;
    try {
        $db = Database::get();
        $cols = $db->query("SHOW COLUMNS FROM tests LIKE 'time_limit'")->fetchAll();
        if (!$cols) {
            $db->exec("ALTER TABLE tests ADD COLUMN time_limit INT NOT NULL DEFAULT 0 AFTER allow_review");
        }
    } catch (Exception $e) {}
}

if (!isset($_GET['r'])) { header('Location: ' . url('home')); exit; }

$router->dispatch();