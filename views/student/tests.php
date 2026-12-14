<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <p class="back-link"><a href="<?= url('student') ?>">← К предметам</a></p>
  <div class="page-head">
    <div>
      <h1><?= e($subject['name']) ?></h1>
      <p class="muted subtitle">Выберите тест и начните прохождение</p>
    </div>
  </div>
  <?php if ($e=flash_error()): ?><div class="alert alert-err"><?= e($e) ?></div><?php endif; ?>
  <div class="grid grid-2">
    <?php if (!$tests): ?><div class="alert">В этом предмете нет доступных тестов.</div><?php endif; ?>
    <?php foreach ($tests as $t): ?>
      <div class="card">
        <h3><?= e($t['title']) ?></h3>
        <p class="muted"><?= e($t['description'] ?? '') ?></p>
        <p>Вопросов: <b><?= (int)$t['q_count'] ?></b>
           <?php if ($t['use_bank']): ?> (банк, будет <?= (int)$t['bank_count'] ?>)<?php endif; ?>
           <?php if ((int)$t['time_limit'] > 0): ?> · <span class="badge badge-neutral"><?= (int)$t['time_limit'] ?> мин</span><?php endif; ?></p>
        <?php if ($t['last_attempt']): ?><p><span class="badge badge-ok">Уже пройден</span></p><?php endif; ?>
        <form method="post" action="<?= url('student/attempt/start') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="test_id" value="<?= (int)$t['id'] ?>">
          <button class="btn btn-primary" type="submit">Начать тест</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>