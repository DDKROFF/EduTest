<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <div class="page-head">
    <div>
      <h1>Предметы</h1>
      <p class="muted subtitle">Предметы и закреплённые за ними преподаватели</p>
    </div>
  </div>
  <?php if ($m=flash_ok()): ?><div class="alert alert-ok"><?= e($m) ?></div><?php endif; ?>
  <?php if ($e=flash_error()): ?><div class="alert alert-err"><?= e($e) ?></div><?php endif; ?>

  <div class="card">
    <form method="post" action="<?= url('admin/subjects/create') ?>" class="form-row">
      <?= csrf_field() ?>
      <input type="text" name="name" placeholder="Название предмета" required>
      <select name="teacher_id">
        <option value="">— преподаватель —</option>
        <?php foreach ($teachers as $t): ?><option value="<?= (int)$t['id'] ?>"><?= e($t['full_name']) ?></option><?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit">Создать</button>
    </form>
  </div>

  <div class="card">
    <input type="text" class="table-search" placeholder="Поиск по названию или преподавателю…" oninput="filterTable('subjectsTable', this.value)">
    <div class="table-wrap"><table class="table" id="subjectsTable">
      <thead><tr><th>ID</th><th>Название</th><th>Преподаватель</th><th>Действия</th></tr></thead>
      <tbody>
      <?php foreach ($subjects as $s): ?>
        <tr>
          <td><?= (int)$s['id'] ?></td>
          <td><?= e($s['name']) ?></td>
          <td><?= e($s['teacher_name'] ?? '—') ?></td>
          <td class="row-actions">
            <details class="popover">
              <summary class="btn btn-ghost btn-sm">Изменить</summary>
              <form method="post" action="<?= url('admin/subjects/edit') ?>" class="popover-form">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                <label>Преподаватель
                  <select name="teacher_id">
                    <option value="">— нет —</option>
                    <?php foreach ($teachers as $t): ?>
                      <option value="<?= (int)$t['id'] ?>" <?= $s['teacher_id']==$t['id']?'selected':'' ?>><?= e($t['full_name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </label>
                <button class="btn btn-primary btn-sm" type="submit">Сохранить</button>
              </form>
            </details>
            
            <form method="post" action="<?= url('admin/subjects/delete') ?>" onsubmit="return confirm('Удалить предмет?')">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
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