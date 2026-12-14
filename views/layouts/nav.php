<?php
if (Auth::check()):
  $u = Auth::user();
  $cur = $_GET['r'] ?? '';
  if ($u['role'] === 'admin') {
    $menu = [
      'admin'         => 'Панель',
      'admin/users'   => 'Пользователи',
      'admin/groups'  => 'Группы',
      'admin/subjects'=> 'Предметы',
      'admin/stats'   => 'Статистика',
    ];
  } elseif ($u['role'] === 'teacher') {
    $menu = [
      'teacher'             => 'Мои тесты',
      'teacher/test/create' => 'Создать тест',
      'teacher/stats'       => 'Статистика',
    ];
  } else {
    $menu = [
      'student'         => 'Мои предметы',
      'student/results' => 'Результаты',
    ];
  }
  if ($u['role'] !== 'admin' && $u['role'] !== 'teacher' && $cur === 'attempt/review') $cur = 'student/results';
  $active = '';
  foreach (array_keys($menu) as $path) {
    if ($cur === $path || strpos($cur, $path . '/') === 0) {
      if (strlen($path) > strlen($active)) $active = $path;
    }
  }
  $roleLabel = $u['role'] === 'admin' ? 'Админ' : ($u['role'] === 'teacher' ? 'Преподаватель' : 'Студент');
?>
<header class="topbar">
  <div class="topbar-inner">
    <a class="brand" href="<?= url($u['role']) ?>"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5l5 5L20 6.5"/></svg></span><span>Платформа онлайн-тестов</span></a>
    <nav class="menu" aria-label="Основная навигация">
      <?php foreach ($menu as $path => $label): ?>
        <a href="<?= url($path) ?>"<?= $path === $active ? ' class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="userbox">
      <span class="user-role"><?= $roleLabel ?></span>
      <span><?= e($u['full_name']) ?></span>
      <a class="btn btn-ghost btn-sm" href="<?= url('logout') ?>">Выйти</a>
    </div>
  </div>
</header>
<?php endif; ?>
