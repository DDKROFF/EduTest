<?php
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/nav.php';

$role = Auth::role();
$backUrl = url('student/results');
if ($role === 'teacher') $backUrl = url('teacher/stats');
if ($role === 'admin')   $backUrl = url('admin/stats');

$pct = $attempt['max_score'] > 0 ? round($attempt['score'] / $attempt['max_score'] * 100, 1) : 0;
?>

<main class="container">
  <p class="back-link"><a href="<?= $backUrl ?>">← Назад</a></p>

  <div class="page-head">
    <div>
      <h1>Разбор попытки</h1>
      <p class="muted">
        <?= e($attempt['test_title']) ?> · <?= e($attempt['subject_name']) ?>
      </p>
    </div>
    <div>
      <span class="pct-badge <?= pct_class($pct) ?>" style="font-size:16px; padding:6px 12px;">
        <?= e($attempt['score']) ?> / <?= e($attempt['max_score']) ?> · <?= $pct ?>%
      </span>
    </div>
  </div>

  <div class="card">
    <div class="review-meta">
      <div><span class="muted">Студент:</span> <b><?= e($attempt['student_name']) ?></b>
        <?php if ($attempt['group_name']): ?> <span class="muted">(<?= e($attempt['group_name']) ?>)</span><?php endif; ?></div>
      <div><span class="muted">Завершено:</span> <?= e($attempt['finished_at']) ?></div>
    </div>
  </div>

  <?php if (!$questions): ?>
    <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8l4 4v14H6V3z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg></div><p>Нет вопросов в этой попытке</p></div>
  <?php endif; ?>

  <?php foreach ($questions as $i => $q): ?>
    <div class="review-question">
      <h3>
        <?= $i + 1 ?>. <?= e($q['text']) ?>
        <span class="badge" style="margin-left:8px;">
          <?= e($q['earned']) ?> / <?= e($q['max_points']) ?> б.
        </span>
      </h3>

      <?php if ($q['image']): ?>
        <img class="q-img" src="<?= UPLOAD_URL . e($q['image']) ?>" alt="">
      <?php endif; ?>

      <?php if ($q['type'] === 'single' || $q['type'] === 'multiple'): ?>
        <?php
          $chosen = $q['student_answer']['answer_ids'] ?? [];
          $chosen = array_map('intval', is_array($chosen) ? $chosen : []);
        ?>
        <div class="answers-review">
          <?php foreach ($q['answers'] as $a):
            $isCorrect = (int)$a['is_correct'] === 1;
            $isChosen  = in_array((int)$a['id'], $chosen, true);
            $cls = '';
            if ($isCorrect && $isChosen)  $cls = 'review-ok';
            elseif ($isCorrect && !$isChosen) $cls = 'review-missed';
            elseif (!$isCorrect && $isChosen) $cls = 'review-wrong';
          ?>
            <div class="review-answer <?= $cls ?>">
              <span class="review-mark"><?= $isChosen ? '☑' : '☐' ?></span>
              <span class="review-text"><?= e($a['text']) ?></span>
              <?php if ($isCorrect && $isChosen): ?><span class="badge badge-ok">верно</span><?php endif; ?>
              <?php if ($isCorrect && !$isChosen): ?><span class="badge badge-warn">пропущен</span><?php endif; ?>
              <?php if (!$isCorrect && $isChosen): ?><span class="badge badge-warn">неверно</span><?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php elseif ($q['type'] === 'matching'): ?>
        <?php $pairs = $q['student_answer']['pairs'] ?? []; ?>
        <div class="table-wrap"><table class="table">
          <thead><tr><th>Левая часть</th><th>Ответ студента</th><th>Верный</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($q['answers'] as $a):
              $correct = $a['match_key'];
              $given   = $pairs[$a['id']] ?? '—';
              $isOk    = ($given === $correct);
            ?>
              <tr class="<?= $isOk ? 'row-ok' : 'row-bad' ?>">
                <td><?= e($a['text']) ?></td>
                <td><?= $given !== '' ? e($given) : '<span class="muted">—</span>' ?></td>
                <td><?= e($correct) ?></td>
                <td><?= $isOk ? '✓' : '✗' ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>