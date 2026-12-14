<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <div class="page-head">
    <div>
      <h1>Группы</h1>
      <p class="muted subtitle">Управление студенческими группами и составом</p>
    </div>
  </div>
  <?php if ($m=flash_ok()): ?><div class="alert alert-ok"><?= e($m) ?></div><?php endif; ?>
  <?php if ($e=flash_error()): ?><div class="alert alert-err"><?= e($e) ?></div><?php endif; ?>

  <div class="card">
    <h2>Создать группу</h2>
    <form method="post" action="<?= url('admin/groups/create') ?>" class="form-row">
      <?= csrf_field() ?>
      <input type="text" name="name" placeholder="Название группы" required>
      <button class="btn btn-primary" type="submit">Создать</button>
    </form>
  </div>

  <div class="card">
    <input type="text" class="table-search" placeholder="Поиск по названию…" oninput="filterTable('groupsTable', this.value)">
    <div class="table-wrap"><table class="table" id="groupsTable">
      <thead><tr><th>ID</th><th>Название</th><th>Студентов</th><th>Действия</th></tr></thead>
      <tbody>
      <?php if (!$groups): ?>
        <tr><td colspan="4" class="muted">Групп пока нет</td></tr>
      <?php endif; ?>
      <?php foreach ($groups as $g): ?>
        <tr>
          <td><?= (int)$g['id'] ?></td>
          <td><a href="<?= url('admin/groups/view', ['id'=>$g['id']]) ?>"><b><?= e($g['name']) ?></b></a></td>
          <td><?= (int)$g['cnt'] ?></td>
          <td class="row-actions">
            <a class="btn btn-ghost btn-sm" href="<?= url('admin/groups/view', ['id'=>$g['id']]) ?>">Состав</a>
            <details class="popover">
              <summary class="btn btn-ghost btn-sm">Переименовать</summary>
              <form method="post" action="<?= url('admin/groups/rename') ?>" class="popover-form">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                <input type="text" name="name" value="<?= e($g['name']) ?>" required>
                <button class="btn btn-primary btn-sm" type="submit">OK</button>
              </form>
            </details>
            <form method="post" action="<?= url('admin/groups/delete') ?>" style="display:inline"
                  onsubmit="return confirm('Удалить группу?')">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
              <button class="btn btn-danger btn-sm">Удалить</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</main>
<script src="<?= BASE_URL ?>/style/js/admin-tables.js"></script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>