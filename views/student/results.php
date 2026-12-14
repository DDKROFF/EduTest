<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <div class="page-head">
    <div>
      <h1>Мои результаты</h1>
      <p class="muted subtitle">История пройденных тестов и баллы</p>
    </div>
  </div>
  <?php if ($m=flash_ok()): ?><div class="alert alert-ok"><?= e($m) ?></div><?php endif; ?>
  <?php if ($e=flash_error()): ?><div class="alert alert-err"><?= e($e) ?></div><?php endif; ?>
  <?php if (!$results): ?>
    <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8l4 4v14H6V3z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg></div><p>Пока нет результатов</p></div>
  <?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Тест</th><th>Предмет</th><th>Баллы</th><th>Из</th><th>%</th><th>Дата</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($results as $r):
      $pct = $r['max_score'] > 0 ? round($r['score'] / $r['max_score'] * 100, 1) : 0;
    ?>
      <tr>
        <td><?= e($r['test_title']) ?></td>
        <td><?= e($r['subject_name']) ?></td>
        <td><?= e($r['score']) ?></td>
        <td><?= e($r['max_score']) ?></td>
        <td><b class="pct-badge <?= pct_class($pct) ?>"><?= $pct ?>%</b></td>
        <td><?= e($r['finished_at']) ?></td>
        <td>
          <?php if ((int)$r['allow_review'] === 1): ?>
            <a class="btn btn-ghost btn-sm" href="<?= url('attempt/review', ['id'=>$r['id']]) ?>">Подробнее</a>
          <?php else: ?>
            <span class="muted">Разбор запрещён</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>