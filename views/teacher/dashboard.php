<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <div class="page-head">
    <div>
      <h1>Мои тесты</h1>
      <p class="muted subtitle">Управление вашими тестами и банками вопросов</p>
    </div>
    <div class="page-actions">
      <?php if ($subjects): ?>
        <a class="btn btn-primary" href="<?= url('teacher/test/create') ?>">
          <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
          Создать тест
        </a>
      <?php endif; ?>
    </div>
  </div>
  <?php if ($m=flash_ok()): ?><div class="alert alert-ok"><?= e($m) ?></div><?php endif; ?>
  <?php if ($e=flash_error()): ?><div class="alert alert-err"><?= e($e) ?></div><?php endif; ?>

  <div class="kpi-row">
    <div class="kpi">
      <span class="kpi-label">Моих тестов</span>
      <b class="kpi-value"><?= (int)$kpi['tests'] ?></b>
    </div>
    <div class="kpi">
      <span class="kpi-label">Завершено попыток</span>
      <b class="kpi-value"><?= (int)$kpi['attempts'] ?></b>
    </div>
    <div class="kpi">
      <span class="kpi-label">Средний результат</span>
      <b class="kpi-value"><?= $kpi['avg_pct'] !== null && $kpi['avg_pct'] !== false ? e($kpi['avg_pct']).'%' : '—' ?></b>
    </div>
    <div class="kpi">
      <span class="kpi-label">Студентов</span>
      <b class="kpi-value"><?= (int)$kpi['students'] ?></b>
    </div>
  </div>

  <?php if (!$subjects): ?>
    <div class="alert alert-err">Администратор не закрепил за вами ни одного предмета.</div>
  <?php endif; ?>

  <?php if ($subjects && !$tests): ?>
    <div class="empty-state">
      <div class="empty-icon">
        <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L20 8l-4-4L4 16v4z"/><path d="m13.5 6.5 4 4"/></svg>
      </div>
      <p>У вас пока нет тестов. Создайте первый — кнопкой вверху справа.</p>
    </div>
  <?php elseif ($subjects): ?>
  <div class="table-wrap"><table class="table">
    <thead>
      <tr>
        <th>Название</th><th>Предмет</th><th>Вопросов</th><th>Попыток</th>
        <th>Банк</th><th>Лимит</th><th>Скрыт</th><th>Разбор</th><th>Действия</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($tests as $t): ?>
      <tr>
        <td><a href="<?= url('teacher/questions', ['test_id'=>$t['id']]) ?>"><?= e($t['title']) ?></a></td>
        <td><?= e($t['subject_name']) ?></td>
        <td><?= (int)$t['q_count'] ?></td>
        <td><?= (int)$t['a_count'] ?></td>
        <td><?= $t['use_bank'] ? 'да ('.$t['bank_count'].')' : 'нет' ?></td>
        <td><?= (int)$t['time_limit'] > 0 ? '<span class="badge badge-neutral">'.(int)$t['time_limit'].' мин</span>' : '<span class="muted">—</span>' ?></td>
        <td><?= $t['is_hidden'] ? '<span class="badge badge-warn">скрыт</span>' : '<span class="badge badge-ok">виден</span>' ?></td>
        <td>
          <?php if ((int)$t['allow_review'] === 1): ?>
            <span class="badge badge-ok">разрешён</span>
          <?php else: ?>
            <span class="badge badge-warn">запрещён</span>
          <?php endif; ?>
        </td>
        <td class="row-actions">
          <a class="btn btn-ghost btn-sm" href="<?= url('teacher/questions', ['test_id'=>$t['id']]) ?>">Вопросы</a>
          <a class="btn btn-ghost btn-sm" href="<?= url('teacher/test/edit', ['id'=>$t['id']]) ?>">Изменить</a>
          <a class="btn btn-ghost btn-sm" href="<?= url('teacher/stats', ['test_id'=>$t['id']]) ?>">Статистика</a>
          <form method="post" action="<?= url('teacher/test/toggle_review') ?>" style="display:inline">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <button class="btn btn-ghost btn-sm">
              <?= (int)$t['allow_review'] === 1 ? 'Запретить разбор' : 'Разрешить разбор' ?>
            </button>
          </form>
          <form method="post" action="<?= url('teacher/test/toggle') ?>" style="display:inline">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <button class="btn btn-ghost btn-sm"><?= $t['is_hidden'] ? 'Показать' : 'Скрыть' ?></button>
          </form>
          <form method="post" action="<?= url('teacher/test/delete') ?>" style="display:inline" onsubmit="return confirm('Удалить тест?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <button class="btn btn-danger btn-sm">Удалить</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>