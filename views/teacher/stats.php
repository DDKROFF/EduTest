<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>

<?php
$slices = [
    ['label'=>'Отлично (≥80%)',             'value'=>$dist['excellent'],    'color'=>'#16a34a'],
    ['label'=>'Хорошо (60–79%)',            'value'=>$dist['good'],         'color'=>'#2563eb'],
    ['label'=>'Удовлетворительно (40–59%)', 'value'=>$dist['satisfactory'], 'color'=>'#f59e0b'],
    ['label'=>'Неудовлетворительно (<40%)', 'value'=>$dist['fail'],         'color'=>'#dc2626'],
];
$total = array_sum(array_column($slices, 'value'));
$cx = 130; $cy = 130; $r = 110;
?>

<main class="container">
  <div class="page-head">
    <div>
      <h1>Статистика</h1>
      <p class="muted">Показатели по вашим тестам и предметам</p>
    </div>
  </div>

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
      <b class="kpi-value"><?= $kpi['avg_pct'] !== null ? e($kpi['avg_pct']).'%' : '—' ?></b>
    </div>
    <div class="kpi">
      <span class="kpi-label">Студентов прошло</span>
      <b class="kpi-value"><?= (int)$kpi['students'] ?></b>
    </div>
  </div>

  <div class="stats-grid">
    <section class="stats-card">
      <header class="stats-card-head">
        <h2>Качество знаний</h2>
        <p class="muted">Распределение завершённых попыток по проценту выполнения</p>
      </header>
      <?php if ($total === 0): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 20v-6M12 20V6M18 20v-10M4 20h16"/></svg></div><p>Пока нет завершённых попыток</p></div>
      <?php else: ?>
        <div class="pie-wrap">
          <svg viewBox="0 0 260 260" class="pie-chart" role="img" aria-label="Качество знаний">
            <?php
            $angle = 0;
            foreach ($slices as $s) {
                if ($s['value'] <= 0) continue;
                $span = $s['value'] / $total * 360;
                $path = pie_slice_path($cx, $cy, $r, $angle, $angle + $span);
                $end  = $angle + $span;
                if ($path === null) {
                    echo '<circle cx="'.$cx.'" cy="'.$cy.'" r="'.$r.'" fill="'.e($s['color']).'" />';
                } else {
                    echo '<path d="'.$path.'" fill="'.e($s['color']).'"><title>'
                       . e($s['label']).': '.$s['value'].' ('
                       . round($s['value']/$total*100,1).'%)</title></path>';
                }
                $angle = $end;
            }
            echo '<circle cx="'.$cx.'" cy="'.$cy.'" r="'.($r*0.55).'" fill="#ffffff" />';
            echo '<text x="'.$cx.'" y="'.($cy-2).'" text-anchor="middle" class="pie-total">'.$total.'</text>';
            echo '<text x="'.$cx.'" y="'.($cy+20).'" text-anchor="middle" class="pie-total-label">попыток</text>';
            ?>
          </svg>
          <ul class="pie-legend">
            <?php foreach ($slices as $s): $pct = $total ? round($s['value']/$total*100,1) : 0; ?>
              <li>
                <span class="pie-dot" style="background:<?= e($s['color']) ?>"></span>
                <span class="pie-label"><?= e($s['label']) ?></span>
                <b><?= (int)$s['value'] ?></b>
                <span class="muted">(<?= $pct ?>%)</span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </section>

    <section class="stats-card">
      <header class="stats-card-head">
        <h2>Мои тесты</h2>
        <p class="muted">Средний результат и попытки по каждому тесту</p>
      </header>
      <?php if (!$tests): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8l4 4v14H6V3z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg></div><p>У вас пока нет тестов</p></div>
      <?php else: ?>
        <ul class="bar-list">
          <?php foreach ($tests as $t):
              $pct = $t['avg_pct'] !== null ? (float)$t['avg_pct'] : 0;
              $cls = 'bar-'.substr(pct_class($t['avg_pct']!==null?$pct:null), 4);
          ?>
            <li>
              <div class="bar-head">
                <span class="bar-title"><?= e($t['title']) ?>
                  <?php if ($t['is_hidden']): ?><span class="badge badge-warn">скрыт</span><?php endif; ?>
                </span>
                <span class="muted"><?= (int)$t['attempts'] ?> поп.</span>
                <b class="pct-badge <?= pct_class($t['avg_pct']!==null?$pct:null) ?>"><?= $t['avg_pct']!==null?e($t['avg_pct']).'%':'—' ?></b>
              </div>
              <div class="bar-wrap"><div class="bar-fill <?= $cls ?>" style="width:<?= max(0,min(100,$pct)) ?>%"></div></div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </div>

  <section class="stats-section">
    <header class="stats-card-head">
      <h2>Детализация по тесту</h2>
      <p class="muted">Результаты всех студентов по выбранному тесту</p>
    </header>
    <form method="get" class="filter-bar">
      <input type="hidden" name="r" value="teacher/stats">
      <select name="test_id" required>
        <option value="">— выберите тест —</option>
        <?php foreach ($tests as $t): ?>
          <option value="<?= (int)$t['id'] ?>" <?= $tid===(int)$t['id']?'selected':'' ?>><?= e($t['title']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit">Показать</button>
      <?php if ($tid): ?><a class="btn btn-ghost" href="<?= url('teacher/stats') ?>">Сбросить</a><?php endif; ?>
    </form>

    <?php if ($tid && !$detailsTest): ?>
      <div class="alert alert-err">Тест не найден или не принадлежит вам</div>
    <?php elseif ($tid && !$details): ?>
      <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m20 20-3.8-3.8"/></svg></div><p>По этому тесту ещё нет завершённых попыток</p></div>
    <?php elseif ($details): ?>
      <div class="table-wrap"><table class="table">
        <thead><tr><th>Студент</th><th>Группа</th><th>Баллы</th><th>%</th><th>Дата</th></tr></thead>
        <tbody>
        <?php foreach ($details as $r): ?>
          <tr>
            <td><b><?= e($r['full_name']) ?></b></td>
            <td><?= e($r['group_name'] ?? '—') ?></td>
            <td><?= e($r['score']) ?> / <?= e($r['max_score']) ?></td>
            <td><b class="pct-badge <?= pct_class((float)$r['pct']) ?>"><?= e($r['pct']) ?>%</b></td>
            <td class="muted"><?= e($r['finished_at']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </section>
</main>
<script src="<?= BASE_URL ?>/style/js/stats.js"></script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>