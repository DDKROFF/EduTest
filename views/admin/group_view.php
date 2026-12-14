<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <p class="back-link"><a href="<?= url('admin/groups') ?>">← К группам</a></p>
  <div class="page-head">
    <div>
      <h1>Группа: <?= e($group['name']) ?></h1>
      <p class="muted subtitle">Состав и управление участниками</p>
    </div>
  </div>
  <?php if ($m=flash_ok()): ?><div class="alert alert-ok"><?= e($m) ?></div><?php endif; ?>
  <div class="card">
    <h2>Добавить участника</h2>
    <form method="post" action="<?= url('admin/groups/add_member') ?>" class="form-row">
      <?= csrf_field() ?>
      <input type="hidden" name="group_id" value="<?= (int)$group['id'] ?>">
      <select name="user_id" required>
        <option value="">— студент —</option>
        <?php foreach ($candidates as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= e($c['full_name'].' ('.$c['login'].')') ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit">Добавить</button>
    </form>
  </div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>ФИО</th><th>Логин</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($members as $m): ?>
      <tr>
        <td><?= e($m['full_name']) ?></td>
        <td><?= e($m['login']) ?></td>
        <td>
          <form method="post" action="<?= url('admin/groups/remove_member') ?>">
            <?= csrf_field() ?><input type="hidden" name="group_id" value="<?= (int)$group['id'] ?>">
            <input type="hidden" name="user_id" value="<?= (int)$m['id'] ?>">
            <button class="btn btn-danger btn-sm">Убрать</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>