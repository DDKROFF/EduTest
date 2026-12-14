<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>

<?php
$svg_admin = '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3.2"/><path d="M12 2v3M12 19v3M5 5l2 2M17 17l2 2M2 12h3M19 12h3M5 19l2-2M17 7l2-2"/></svg>';
$svg_teacher = '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L20 8l-4-4L4 16v4z"/><path d="m13.5 6.5 4 4"/></svg>';
$svg_student = '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5L2 9z"/><path d="M6 11v4c0 1.8 2.7 3.5 6 3.5s6-1.7 6-3.5v-4"/><path d="M22 9v5"/></svg>';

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
      <h1>Панель администратора</h1>
      <p class="muted">Сводная информация и быстрые действия</p>
    </div>
  </div>

  <div class="quick-actions">
    <a href="<?= url('admin/users') ?>" class="quick-action">
      <div class="qa-icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c0-3.2 2.4-5.5 5.5-5.5s5.5 2.3 5.5 5.5"/><path d="M16 5.6a3.2 3.2 0 0 1 0 5.4M17.5 13.6c2.1.7 3.5 2.6 3.5 4.9"/></svg></div>
      <div class="qa-title">Пользователи</div>
      <div class="qa-sub">Создать / изменить аккаунт</div>
    </a>
    <a href="<?= url('admin/groups') ?>" class="quick-action">
      <div class="qa-icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2.5h8a2 2 0 0 1 2 2V17a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/></svg></div>
      <div class="qa-title">Группы</div>
      <div class="qa-sub">Управление составом</div>
    </a>
    <a href="<?= url('admin/subjects') ?>" class="quick-action">
      <div class="qa-icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6c2.5-1.5 5.5-1.5 9 0 3.5-1.5 6.5-1.5 9 0v12c-2.5-1.5-5.5-1.5-9 0-3.5-1.5-6.5-1.5-9 0V6z"/><path d="M12 6v12"/></svg></div>
      <div class="qa-title">Предметы</div>
      <div class="qa-sub">Закрепить преподавателя</div>
    </a>
    <a href="<?= url('admin/stats') ?>" class="quick-action">
      <div class="qa-icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 20v-6M12 20V6M18 20v-10M4 20h16"/></svg></div>
      <div class="qa-title">Отчёты</div>
      <div class="qa-sub">Развёрнутая статистика</div>
    </a>
  </div>

  <div class="kpi-row">
    <div class="kpi">
      <span class="kpi-label">Отправлено ответов</span>
      <b class="kpi-value"><?= (int)$kpi['attempts'] ?></b>
    </div>
    <div class="kpi">
      <span class="kpi-label">Средний результат</span>
      <b class="kpi-value"><?= $kpi['avg_pct'] !== null && $kpi['avg_pct'] !== false ? e($kpi['avg_pct']).'%' : '—' ?></b>
    </div>
    <div class="kpi">
      <span class="kpi-label">Тестов в системе</span>
      <b class="kpi-value"><?= (int)$kpi['tests'] ?></b>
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
        <p class="muted">Распределение завершённых ответов по проценту выполнения</p>
      </header>
      <?php if ($total === 0): ?>
        <div class="empty-state">
          <div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 20v-6M12 20V6M18 20v-10M4 20h16"/></svg></div>
          <p>Пока нет завершённых ответов</p>
        </div>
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
            echo '<text x="'.$cx.'" y="'.($cy+20).'" text-anchor="middle" class="pie-total-label">ответов</text>';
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
        <h2>Средний результат по предметам</h2>
        <p class="muted">Доля правильных ответов по всем завершённым тестам</p>
      </header>
      <?php if (!$bySubjects): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6c2.5-1.5 5.5-1.5 9 0 3.5-1.5 6.5-1.5 9 0v12c-2.5-1.5-5.5-1.5-9 0-3.5-1.5-6.5-1.5-9 0V6z"/><path d="M12 6v12"/></svg></div><p>Нет данных</p></div>
      <?php else: ?>
        <ul class="bar-list">
          <?php foreach ($bySubjects as $s):
              $pct = $s['avg_pct'] !== null ? (float)$s['avg_pct'] : 0;
              $cls = 'bar-'.substr(pct_class($pct), 4);
          ?>
            <li>
              <div class="bar-head">
                <span class="bar-title"><?= e($s['subject_name']) ?></span>
                <span class="muted"><?= (int)$s['attempts'] ?> поп.</span>
                <b class="pct-badge <?= pct_class($s['avg_pct']!==null?(float)$s['avg_pct']:null) ?>">
                  <?= $s['avg_pct'] !== null ? e($s['avg_pct']).'%' : '—' ?>
                </b>
              </div>
              <div class="bar-wrap"><div class="bar-fill <?= $cls ?>" style="width:<?= max(0,min(100,$pct)) ?>%"></div></div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </div>

  <div class="stats-grid">
    <section class="stats-card">
      <header class="stats-card-head">
        <h2>Последние завершённые ответы</h2>
        <p class="muted">Свежие результаты студентов</p>
      </header>
      <?php if (!$recentAttempts): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8l4 4v14H6V3z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg></div><p>Пока нет ответов</p></div>
      <?php else: ?>
        <ul class="activity-list">
          <?php foreach ($recentAttempts as $r):
              $pct = $r['max_score'] > 0 ? round($r['score']/$r['max_score']*100,1) : 0;
          ?>
            <li class="activity-item">
              <div class="activity-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/></svg></div>
              <div class="activity-body">
                <div class="activity-title"><?= e($r['student_name']) ?></div>
                <div class="activity-meta">
                  <?= e($r['group_name'] ?? '—') ?> · <?= e($r['test_title']) ?>
                </div>
              </div>
              <div class="activity-side pct-badge <?= pct_class($pct) ?>"><?= $pct ?>%</div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <section class="stats-card">
      <header class="stats-card-head">
        <h2>Недавно добавленные пользователи</h2>
        <p class="muted">Последние зарегистрированные аккаунты</p>
      </header>
      <?php if (!$recentUsers): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.9 3.1-6 7-6s7 2.1 7 6"/></svg></div><p>Пользователей нет</p></div>
      <?php else: ?>
        <ul class="activity-list">
          <?php foreach ($recentUsers as $u):
              $icon = $u['role'] === 'admin' ? $svg_admin : ($u['role'] === 'teacher' ? $svg_teacher : $svg_student);
              $roleLabel = $u['role'] === 'admin' ? 'Админ' : ($u['role'] === 'teacher' ? 'Преподаватель' : 'Студент');
          ?>
            <li class="activity-item">
              <div class="activity-icon"><?= $icon ?></div>
              <div class="activity-body">
                <div class="activity-title"><?= e($u['full_name']) ?></div>
                <div class="activity-meta">
                  <?= e($roleLabel) ?> · <?= e($u['login']) ?><?= $u['group_name'] ? ' · '.e($u['group_name']) : '' ?>
                </div>
              </div>
              <a href="<?= url('admin/users') ?>" class="btn btn-ghost btn-sm">→</a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </div>

  <div class="card">
    <h2 style="margin-top:0;">Всего в системе</h2>
    <div class="grid grid-4" style="margin-bottom:0;">
      <div class="stat-card"><span>Пользователей</span><b><?= (int)$stats['users'] ?></b></div>
      <div class="stat-card"><span>Студентов</span><b><?= (int)$stats['students'] ?></b></div>
      <div class="stat-card"><span>Преподавателей</span><b><?= (int)$stats['teachers'] ?></b></div>
      <div class="stat-card"><span>Групп</span><b><?= (int)$stats['groups'] ?></b></div>
      <div class="stat-card"><span>Предметов</span><b><?= (int)$stats['subjects'] ?></b></div>
      <div class="stat-card"><span>Тестов</span><b><?= (int)$stats['tests'] ?></b></div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
<script src="<?= BASE_URL ?>/style/js/stats.js"></script>