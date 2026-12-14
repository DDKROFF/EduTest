<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <div class="student-hero">
    <img src="<?= url('photo', ['id'=>$me['id'], 'v'=>$me['photo_updated_at'] ?? 0]) ?>"
         alt="<?= e($me['full_name']) ?>" class="avatar-xl">
    <div class="student-hero-text">
      <h1><?= e($me['full_name']) ?></h1>
      <p class="muted">
        <?= e($me['login']) ?>
        <?php if ($me['group_name']): ?> · <?= e($me['group_name']) ?><?php else: ?> · без группы<?php endif; ?>
      </p>
    </div>
    <a class="btn btn-ghost btn-sm student-hero-link" href="<?= url('student/results') ?>">
      Мои результаты
      <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
  </div>

  <div class="kpi-row">
    <div class="kpi">
      <span class="kpi-label">Тестов пройдено</span>
      <b class="kpi-value"><?= (int)$kpi['attempts'] ?></b>
    </div>
    <div class="kpi">
      <span class="kpi-label">Средний результат</span>
      <b class="kpi-value"><?= $kpi['avg_pct'] !== null && $kpi['avg_pct'] !== false ? e($kpi['avg_pct']).'%' : '—' ?></b>
    </div>
    <div class="kpi">
      <span class="kpi-label">Лучший результат</span>
      <b class="kpi-value"><?= $kpi['best_pct'] !== null && $kpi['best_pct'] !== false ? e($kpi['best_pct']).'%' : '—' ?></b>
    </div>
  </div>

  <div class="section-head">
    <h2>Мои предметы</h2>
    <p class="muted">Выберите предмет, чтобы пройти тест</p>
  </div>
  <div class="grid grid-3">
    <?php if (!$subjects): ?>
      <div class="alert alert-err" style="grid-column:1/-1">Доступных предметов пока нет.</div>
    <?php endif; ?>
    <?php foreach ($subjects as $s): ?>
      <a class="subject-card" href="<?= url('student/tests', ['subject_id'=>$s['id']]) ?>">
        <div class="subject-card-icon">
          <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6c2.5-1.5 5.5-1.5 9 0 3.5-1.5 6.5-1.5 9 0v12c-2.5-1.5-5.5-1.5-9 0-3.5-1.5-6.5-1.5-9 0V6z"/><path d="M12 6v12"/></svg>
        </div>
        <h3><?= e($s['name']) ?></h3>
        <p class="muted"><?= e($s['teacher_name'] ?? '—') ?></p>
        <div class="subject-card-foot">
          <span class="badge"><?= (int)$s['tests_count'] ?> тестов</span>
          <svg class="subject-card-arrow" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
