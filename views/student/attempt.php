<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <div class="page-head">
    <div>
      <h1><?= e($attempt['test_title']) ?></h1>
      <p class="muted subtitle">Отвечайте внимательно — после отправки изменить ответы нельзя.</p>
    </div>
    <div class="page-actions">
      <?php if ((int)$attempt['time_limit'] > 0): ?>
        <span class="timer-badge" id="timer-badge" title="Оставшееся время">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2"/><path d="M9 2h6"/>
          </svg>
          <span id="timer-remaining">--:--</span>
        </span>
      <?php endif; ?>
      <span class="badge badge-neutral" id="q-answered-badge"><span id="q-answered-count">0</span> / <?= count($questions) ?> отвечено</span>
    </div>
  </div>

  <div class="attempt-layout">
    <form method="post" action="<?= url('student/attempt/submit') ?>" class="attempt-form"
          data-limit="<?= (int)$attempt['time_limit'] ?>" data-start="<?= strtotime($attempt['started_at']) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="attempt_id" value="<?= (int)$attempt['id'] ?>">
      <?php foreach ($questions as $i => $q): ?>
        <div class="card question-attempt" id="q-<?= (int)$q['id'] ?>">
          <h3>
            <span class="q-index" aria-hidden="true"><?= $i + 1 ?></span>
            <span class="q-text"><?= e($q['text']) ?></span>
            <span class="badge"><?= e($q['points']) ?> б.</span>
          </h3>
          <?php if ($q['image']): ?>
            <img class="q-img" src="<?= UPLOAD_URL . e($q['image']) ?>" alt="">
          <?php endif; ?>

          <?php if ($q['type'] === 'single'): ?>
            <?php foreach ($q['answers'] as $a): ?>
              <label class="radio">
                <input type="radio" name="q[<?= (int)$q['id'] ?>]" value="<?= (int)$a['id'] ?>">
                <?= e($a['text']) ?>
              </label>
            <?php endforeach; ?>

          <?php elseif ($q['type'] === 'multiple'): ?>
            <?php foreach ($q['answers'] as $a): ?>
              <label class="checkbox">
                <input type="checkbox" name="q[<?= (int)$q['id'] ?>][]" value="<?= (int)$a['id'] ?>">
                <?= e($a['text']) ?>
              </label>
            <?php endforeach; ?>

          <?php elseif ($q['type'] === 'matching'): ?>
            <table class="matching-table">
              <?php foreach ($q['answers'] as $a): ?>
                <tr>
                  <td><?= e($a['text']) ?></td>
                  <td class="matching-arrow" aria-hidden="true">→</td>
                  <td>
                    <select name="q[<?= (int)$q['id'] ?>][<?= (int)$a['id'] ?>]">
                      <option value="">— выберите —</option>
                      <?php foreach ($q['right_options'] as $r): ?>
                        <option value="<?= e($r) ?>"><?= e($r) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                </tr>
              <?php endforeach; ?>
            </table>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <div class="submit-bar">
        <button class="btn btn-primary" type="submit" onclick="return confirm('Отправить на проверку?')">
          Отправить на проверку
        </button>
      </div>
    </form>

    <aside class="qnav" aria-label="Навигация по вопросам">
      <div class="qnav-title">Вопросы</div>
      <div class="qnav-grid">
        <?php foreach ($questions as $i => $q): ?>
          <button type="button" class="qnav-square" data-qid="<?= (int)$q['id'] ?>" aria-label="Вопрос <?= $i + 1 ?>"><?= $i + 1 ?></button>
        <?php endforeach; ?>
      </div>
      <p class="qnav-hint"><span class="qnav-dot"></span>не отвечено<br><span class="qnav-dot qnav-dot-on"></span>отвечено</p>
    </aside>
  </div>
</main>
<script src="<?= BASE_URL ?>/style/js/attempt.js"></script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
