<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <div class="page-head">
    <div>
      <h1>Пользователи</h1>
      <p class="muted subtitle">Управление аккаунтами студентов, преподавателей и администраторов</p>
    </div>
  </div>
  <?php if ($e=flash_error()): ?><div class="alert alert-err"><?= e($e) ?></div><?php endif; ?>
  <?php if ($m=flash_ok()): ?><div class="alert alert-ok"><?= e($m) ?></div><?php endif; ?>

  <form method="get" class="card filter-row">
    <input type="hidden" name="r" value="admin/users">
    <input type="text" name="q" placeholder="Поиск по логину или ФИО" value="<?= e($q) ?>">
    <select name="role">
      <option value="">Все роли</option>
      <option value="admin"   <?= $role==='admin'?'selected':'' ?>>Администратор</option>
      <option value="teacher" <?= $role==='teacher'?'selected':'' ?>>Преподаватель</option>
      <option value="student" <?= $role==='student'?'selected':'' ?>>Студент</option>
    </select>
    <select name="group_id">
      <option value="">Все группы</option>
      <?php foreach ($groups as $g): ?>
        <option value="<?= (int)$g['id'] ?>" <?= $gid==$g['id']?'selected':'' ?>><?= e($g['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-primary" type="submit">Найти</button>
    <?php if ($q||$role||$gid): ?>
      <a class="btn btn-ghost" href="<?= url('admin/users') ?>">Сбросить</a>
    <?php endif; ?>
  </form>

  <div class="card">
    <h2>Создать пользователя</h2>
    <form method="post" action="<?= url('admin/users/create') ?>" class="form-row">
      <?= csrf_field() ?>
      <input type="text" name="login" placeholder="Логин" required>
      <input type="text" name="full_name" placeholder="ФИО" required>
      <input type="password" name="password" placeholder="Пароль" required minlength="4">
      <select name="role" class="role-select" onchange="toggleRoleFields(this)">
        <option value="student">Студент</option>
        <option value="teacher">Преподаватель</option>
        <option value="admin">Администратор</option>
      </select>
      <div class="role-student" style="display:block;">
        <select name="group_id">
          <option value="">— группа —</option>
          <?php foreach ($groups as $g): ?><option value="<?= (int)$g['id'] ?>"><?= e($g['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="role-teacher" style="display:none;">
        <select name="subject_ids[]" multiple size="3" style="min-width:200px;">
          <?php foreach ($subjects as $s): ?>
            <option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn-primary" type="submit">Создать</button>
    </form>
  </div>

  <div class="card">
    <input type="text" class="table-search" placeholder="Быстрый поиск по таблице…" oninput="filterTable('usersTable', this.value)">
    <div class="table-wrap"><table class="table" id="usersTable">
      <thead>
        <tr>
          <th>ID</th><th>Логин</th><th>ФИО</th><th>Роль</th><th>Прикреплен(а)</th>
          <th>Статус</th><th>Действия</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($users as $u):
        $active = isset($u['is_active']) ? (int)$u['is_active'] : 1;
        $isMe   = ($u['id'] == Auth::id());
        $photoV = $u['photo_updated_at'] ?? 0;
      ?>
        <tr class="<?= $active ? '' : 'row-muted' ?>">
          <td><?= (int)$u['id'] ?></td>
          <td><?= e($u['login']) ?></td>
          <td>
            <div class="user-cell">
              <img src="<?= url('photo', ['id'=>$u['id'], 'v'=>$photoV]) ?>" alt="" class="avatar">
              <span><?= e($u['full_name']) ?></span>
            </div>
          </td>
          <td><span class="badge"><?= e($u['role']) ?></span></td>
          <td>
            <?php if ($u['role'] === 'student'): ?>
              <?= e($u['group_name'] ?? '—') ?>
            <?php elseif ($u['role'] === 'teacher'): ?>
              <?php $ts = $teacherSubjects[$u['id']] ?? []; echo $ts ? implode(', ', array_column($ts, 'name')) : '—'; ?>
            <?php else: ?>—<?php endif; ?>
          </td>
          <td>
            <?php if ($active): ?><span class="badge badge-ok">активен</span>
            <?php else: ?><span class="badge badge-warn">заблокирован</span><?php endif; ?>
          </td>
          <td class="row-actions">
            <details class="popover">
              <summary class="btn btn-ghost btn-sm">Изменить</summary>
              <form method="post" action="<?= url('admin/users/edit') ?>" class="popover-form">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <label>Логин <input type="text" name="login" value="<?= e($u['login']) ?>" required></label>
                <label>ФИО <input type="text" name="full_name" value="<?= e($u['full_name']) ?>" required></label>
                <label>Роль
                  <select name="role" class="role-select" onchange="toggleRoleFields(this)" <?= $isMe ? 'disabled' : '' ?>>
                    <option value="student" <?= $u['role']==='student'?'selected':'' ?>>Студент</option>
                    <option value="teacher" <?= $u['role']==='teacher'?'selected':'' ?>>Преподаватель</option>
                    <option value="admin"   <?= $u['role']==='admin'?'selected':''   ?>>Администратор</option>
                  </select>
                  <?php if ($isMe): ?><input type="hidden" name="role" value="admin"><?php endif; ?>
                </label>
                <div class="role-student" style="display: <?= $u['role']==='student'?'block':'none' ?>;">
                  <label>Группа
                    <select name="group_id">
                      <option value="">— нет —</option>
                      <?php foreach ($groups as $g): ?>
                        <option value="<?= (int)$g['id'] ?>" <?= $u['group_id']==$g['id']?'selected':'' ?>><?= e($g['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </label>
                </div>
                <div class="role-teacher" style="display: <?= $u['role']==='teacher'?'block':'none' ?>;">
                  <label>Предметы (Ctrl — мультивыбор)
                    <select name="subject_ids[]" multiple size="3">
                      <?php $ts = array_column($teacherSubjects[$u['id']] ?? [], 'id'); foreach ($subjects as $s): ?>
                        <option value="<?= (int)$s['id'] ?>" <?= in_array($s['id'], $ts) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </label>
                </div>
                <button class="btn btn-primary btn-sm" type="submit">Сохранить</button>
              </form>
            </details>

            <details class="popover">
              <summary class="btn btn-ghost btn-sm">Фото</summary>
              <form method="post" action="<?= url('admin/users/photo') ?>" enctype="multipart/form-data" class="popover-form">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <?php if ($photoV): ?>
                  <div style="text-align:center;"><img src="<?= url('photo', ['id'=>$u['id'], 'v'=>$photoV]) ?>" alt="" class="avatar-lg"></div>
                <?php endif; ?>
                <label>Выберите изображение (JPG, PNG, WEBP, GIF, до 2 МБ)
                  <input type="file" name="photo" accept="image/*" required>
                </label>
                <button class="btn btn-primary btn-sm" type="submit">Загрузить</button>
                <?php if ($photoV): ?>
                  <button class="btn btn-danger btn-sm" type="submit" name="remove" value="1" onclick="return confirm('Удалить фото?')">Удалить фото</button>
                <?php endif; ?>
              </form>
            </details>

            <details class="popover">
              <summary class="btn btn-ghost btn-sm">Пароль</summary>
              <form method="post" action="<?= url('admin/users/password') ?>" class="popover-form">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <label>Новый пароль <input type="password" name="new_password" minlength="4" required></label>
                <button class="btn btn-primary btn-sm" type="submit">Сменить</button>
              </form>
            </details>

            <?php if (!$isMe): ?>
            <form method="post" action="<?= url('admin/users/toggle') ?>" style="display:inline">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <button class="btn btn-ghost btn-sm"><?= $active ? 'Заблокировать' : 'Разблокировать' ?></button>
            </form>
            <form method="post" action="<?= url('admin/users/delete') ?>" style="display:inline" onsubmit="return confirm('Удалить пользователя?')">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <button class="btn btn-danger btn-sm">Удалить</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</main>

<script>
function toggleRoleFields(select) {
  const form = select.closest('form');
  const s = form.querySelector('.role-student');
  const t = form.querySelector('.role-teacher');
  if (!s || !t) return;
  if (select.value === 'student') { s.style.display = 'block'; t.style.display = 'none'; }
  else if (select.value === 'teacher') { s.style.display = 'none'; t.style.display = 'block'; }
  else { s.style.display = 'none'; t.style.display = 'none'; }
}
</script>
<script src="<?= BASE_URL ?>/style/js/admin-tables.js"></script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>