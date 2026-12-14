<?php include __DIR__ . '/../layouts/header.php'; ?>
<div class="auth-wrap">
  <form class="auth-card" method="post" action="<?= url('login') ?>">
    <span class="auth-mark" aria-hidden="true">
      <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5l5 5L20 6.5"/></svg>
    </span>
    <h1>Вход</h1>
    <p class="muted">Платформа онлайн-тестирования</p>
    <?php if ($e=flash_error()): ?><div class="alert alert-err"><?= e($e) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <label>Логин <input type="text" name="login" required autofocus autocomplete="username"></label>
    <label>Пароль <input type="password" name="password" required autocomplete="current-password"></label>
    <?php
      $jitter = [];
      foreach (str_split($captcha) as $i => $c) {
          $jitter[] = [
              'ch' => $c,
              'x'  => 26 + $i * 40,
              'y'  => 36 + random_int(-3, 3),
              'r'  => random_int(-16, 16),
              'f'  => ['#4f46e5', '#0f172a', '#0ea5e9', '#db2777'][random_int(0, 3)],
          ];
      }
      $noise = '';
      for ($i = 0; $i < 3; $i++) {
          $noise .= '<path d="M0 '.random_int(8, 48).' Q 46 '.random_int(6, 50).' 95 '.random_int(8, 48).' T 190 '.random_int(6, 50).'" fill="none" stroke="#dfe4ef" stroke-width="1.5"/>';
      }
    ?>
    <label class="captcha-field">
      <span class="captcha-title">Капча</span>
      <svg class="captcha-svg" viewBox="0 0 190 56" role="img" aria-label="Код капчи">
        <rect width="190" height="56" rx="12" fill="#eef2ff"/>
        <?= $noise ?>
        <?php foreach ($jitter as $it): ?>
          <text x="<?= $it['x'] ?>" y="<?= $it['y'] ?>" transform="rotate(<?= $it['r'] ?> <?= $it['x'] ?> <?= $it['y'] ?>)" font-family="Georgia, serif" font-size="25" font-weight="700" letter-spacing="3" fill="<?= $it['f'] ?>"><?= e($it['ch']) ?></text>
        <?php endforeach; ?>
      </svg>
      <input type="text" name="captcha" class="captcha-input" maxlength="4" required autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="4 знака с картинки">
    </label>
    <button class="btn btn-primary btn-block" type="submit">Войти</button>
  </form>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
