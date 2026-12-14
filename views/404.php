<?php include __DIR__ . '/layouts/header.php'; include __DIR__ . '/layouts/nav.php'; ?>
<main class="container not-found">
  <div class="empty-state">
    <div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m20 20-3.8-3.8"/></svg></div>
    <h1 style="font-size:26px;margin-bottom:8px;">404</h1>
    <p>Страница не найдена. Проверьте адрес или вернитесь в навигацию.</p>
    <div style="margin-top:18px;"><a class="btn btn-ghost" href="<?= url('home') ?>">На главную</a></div>
  </div>
</main>
<?php include __DIR__ . '/layouts/footer.php'; ?>
