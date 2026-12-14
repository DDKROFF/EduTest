<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>

<main class="container">
  <div class="page-head">
    <div>
      <h1>Статистика</h1>
      <p class="muted">Развёрнутые отчёты по тестам, группам и студентам</p>
    </div>
  </div>

  <section class="stats-section">
    <header class="stats-card-head">
      <h2>Статистика по студенту</h2>
      <p class="muted">Введите ФИО или логин, чтобы найти студента и посмотреть его результаты</p>
    </header>
    <form method="get" class="filter-bar" style="margin-bottom: 14px;">
      <input type="hidden" name="r" value="admin/stats">
      <input type="hidden" name="test_id" value="<?= $testId ?>">
      <input type="hidden" name="group_id" value="<?= $groupId ?>">
      <input type="hidden" name="sg_group_id" value="<?= $sgGroupId ?>">
      <input type="hidden" name="sg_subject_id" value="<?= $sgSubjId ?>">
      <input type="hidden" name="og_group_id" value="<?= $ogGroupId ?>">
      <input type="text" name="student_search" value="<?= e($studentQuery) ?>" placeholder="Введите ФИО или логин...">
      <button class="btn btn-primary" type="submit">Найти</button>
      <?php if ($studentQuery || $studentId): ?>
        <a class="btn btn-ghost" href="<?= url('admin/stats') ?>">Сбросить</a>
      <?php endif; ?>
    </form>

    <?php if ($studentQuery && !$studentId): ?>
      <?php if (!$studentList): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m20 20-3.8-3.8"/></svg></div><p>Студенты не найдены</p></div>
      <?php else: ?>
        <div class="table-wrap"><table class="table">
          <thead><tr><th>ФИО</th><th>Логин</th><th>Группа</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($studentList as $st): ?>
              <tr>
                <td><b><?= e($st['full_name']) ?></b></td>
                <td class="muted"><?= e($st['login']) ?></td>
                <td><?= e($st['group_name'] ?? '—') ?></td>
                <td>
                  <a href="<?= url('admin/stats', ['student_id'=>$st['id'], 'student_search'=>$studentQuery]) ?>" class="btn btn-ghost btn-sm">Показать успеваемость</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    <?php elseif ($studentId && $studentInfo): ?>
      <div class="student-info-head">
        <div class="activity-icon" style="width:46px;height:46px;"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.9 3.1-6 7-6s7 2.1 7 6"/></svg></div>
        <div>
          <h3 style="margin:0;font-size:17px;"><?= e($studentInfo['full_name']) ?></h3>
          <p class="muted" style="margin:3px 0 0;">Логин: <b><?= e($studentInfo['login']) ?></b> · Группа: <b><?= e($studentInfo['group_name'] ?? '—') ?></b></p>
        </div>
      </div>

      <?php if (!$studentStats): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8l4 4v14H6V3z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg></div><p>Студент ещё не проходил тесты</p></div>
      <?php else: ?>
        <div class="table-wrap"><table class="table">
          <thead><tr><th>Тест</th><th>Предмет</th><th>Баллы</th><th>%</th><th>Дата</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($studentStats as $r): $pct = $r['max_score']>0 ? round($r['score']/$r['max_score']*100,1) : 0; ?>
              <tr>
                <td><b><?= e($r['test_title']) ?></b></td>
                <td><?= e($r['subject_name']) ?></td>
                <td><?= e($r['score']) ?> / <?= e($r['max_score']) ?></td>
                <td><b class="pct-badge <?= pct_class($pct) ?>"><?= $pct ?>%</b></td>
                <td class="muted"><?= e($r['finished_at']) ?></td>
                <td><a class="btn btn-ghost btn-sm" href="<?= url('attempt/review', ['id'=>$r['attempt_id']]) ?>">Подробнее</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <section class="stats-section">
    <header class="stats-card-head">
      <h2>1. Статистика по тестам</h2>
      <p class="muted">Средний результат и количество попыток по каждому тесту</p>
    </header>
    <?php if (!$byTests): ?>
      <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8l4 4v14H6V3z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg></div><p>Тестов пока нет</p></div>
    <?php else: ?>
      <div class="table-wrap"><table class="table">
        <thead><tr><th>Тест</th><th>Предмет</th><th>Попыток</th><th>Средний %</th><th>Динамика</th></tr></thead>
        <tbody>
        <?php foreach ($byTests as $t):
            $pct = $t['avg_pct'] !== null ? (float)$t['avg_pct'] : 0;
            $cls = 'bar-'.substr(pct_class($t['avg_pct']!==null?$pct:null), 4);
        ?>
          <tr>
            <td><b><?= e($t['title']) ?></b></td>
            <td><?= e($t['subject_name']) ?></td>
            <td><?= (int)$t['attempts'] ?></td>
            <td><b class="pct-badge <?= pct_class($t['avg_pct']!==null?$pct:null) ?>"><?= $t['avg_pct']!==null?e($t['avg_pct']).'%':'—' ?></b></td>
            <td style="min-width:140px">
              <div class="bar-wrap"><div class="bar-fill <?= $cls ?>" style="width:<?= max(0,min(100,$pct)) ?>%"></div></div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </section>

  <section class="stats-section">
    <header class="stats-card-head">
      <h2>2. По одному тесту для группы</h2>
      <p class="muted">Результаты студентов выбранной группы по конкретному тесту</p>
    </header>
    <form method="get" class="filter-bar">
      <input type="hidden" name="r" value="admin/stats">
      <input type="hidden" name="sg_group_id" value="<?= $sgGroupId ?>">
      <input type="hidden" name="sg_subject_id" value="<?= $sgSubjId ?>">
      <input type="hidden" name="og_group_id" value="<?= $ogGroupId ?>">
      <input type="hidden" name="student_search" value="<?= e($studentQuery) ?>">
      <input type="hidden" name="student_id" value="<?= $studentId ?>">
      <select name="test_id" required>
        <option value="">— тест —</option>
        <?php foreach ($tests as $t): ?>
          <option value="<?= (int)$t['id'] ?>" <?= $testId===(int)$t['id']?'selected':'' ?>><?= e($t['title']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="group_id" required>
        <option value="">— группа —</option>
        <?php foreach ($groups as $g): ?>
          <option value="<?= (int)$g['id'] ?>" <?= $groupId===(int)$g['id']?'selected':'' ?>><?= e($g['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit">Показать</button>
    </form>
    <?php if ($testId && $groupId): ?>
      <?php if (!$testByGroup): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m20 20-3.8-3.8"/></svg></div><p>По этому тесту в группе нет завершённых попыток</p></div>
      <?php else: ?>
        <div class="table-wrap"><table class="table">
          <thead><tr><th>Студент</th><th>Логин</th><th>Баллы</th><th>%</th><th>Дата</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($testByGroup as $r): ?>
            <tr>
              <td><b><?= e($r['full_name']) ?></b></td>
              <td class="muted"><?= e($r['login']) ?></td>
              <td><?= e($r['score']) ?> / <?= e($r['max_score']) ?></td>
              <td><b class="pct-badge <?= pct_class((float)$r['pct']) ?>"><?= e($r['pct']) ?>%</b></td>
              <td class="muted"><?= e($r['finished_at']) ?></td>
              <td><a class="btn btn-ghost btn-sm" href="<?= url('attempt/review', ['id'=>$r['attempt_id']]) ?>">Подробнее</a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <section class="stats-section">
    <header class="stats-card-head">
      <h2>3. Успеваемость группы по предмету</h2>
      <p class="muted">Средний результат студентов группы по выбранному предмету</p>
    </header>
    <form method="get" class="filter-bar">
      <input type="hidden" name="r" value="admin/stats">
      <input type="hidden" name="test_id" value="<?= $testId ?>">
      <input type="hidden" name="group_id" value="<?= $groupId ?>">
      <input type="hidden" name="og_group_id" value="<?= $ogGroupId ?>">
      <input type="hidden" name="student_search" value="<?= e($studentQuery) ?>">
      <input type="hidden" name="student_id" value="<?= $studentId ?>">
      <select name="sg_group_id" required>
        <option value="">— группа —</option>
        <?php foreach ($groups as $g): ?>
          <option value="<?= (int)$g['id'] ?>" <?= $sgGroupId===(int)$g['id']?'selected':'' ?>><?= e($g['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="sg_subject_id" required>
        <option value="">— предмет —</option>
        <?php foreach ($subj as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= $sgSubjId===(int)$s['id']?'selected':'' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit">Показать</button>
    </form>
    <?php if ($sgGroupId && $sgSubjId): ?>
      <?php if (!$subjGroup): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19l5-7 4 4 7-9"/></svg></div><p>В группе нет студентов</p></div>
      <?php else: ?>
        <div class="table-wrap"><table class="table">
          <thead><tr><th>Студент</th><th>Попыток</th><th>Средний %</th><th>Динамика</th></tr></thead>
          <tbody>
          <?php foreach ($subjGroup as $r):
              $pct = $r['avg_pct'] !== null ? (float)$r['avg_pct'] : 0;
              $cls = 'bar-'.substr(pct_class($r['avg_pct']!==null?$pct:null), 4);
          ?>
            <tr>
              <td><b><?= e($r['full_name']) ?></b> <small class="muted"><?= e($r['login']) ?></small></td>
              <td><?= (int)$r['attempts'] ?></td>
              <td><b class="pct-badge <?= pct_class($r['avg_pct']!==null?$pct:null) ?>"><?= $r['avg_pct']!==null?e($r['avg_pct']).'%':'—' ?></b></td>
              <td style="min-width:140px">
                <div class="bar-wrap"><div class="bar-fill <?= $cls ?>" style="width:<?= max(0,min(100,$pct)) ?>%"></div></div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <section class="stats-section">
    <header class="stats-card-head">
      <h2>4. Успеваемость всей группы</h2>
      <p class="muted">Средний результат по всем предметам и тестам для выбранной группы</p>
    </header>
    <form method="get" class="filter-bar">
      <input type="hidden" name="r" value="admin/stats">
      <input type="hidden" name="test_id" value="<?= $testId ?>">
      <input type="hidden" name="group_id" value="<?= $groupId ?>">
      <input type="hidden" name="sg_group_id" value="<?= $sgGroupId ?>">
      <input type="hidden" name="sg_subject_id" value="<?= $sgSubjId ?>">
      <input type="hidden" name="student_search" value="<?= e($studentQuery) ?>">
      <input type="hidden" name="student_id" value="<?= $studentId ?>">
      <select name="og_group_id" required>
        <option value="">— группа —</option>
        <?php foreach ($groups as $g): ?>
          <option value="<?= (int)$g['id'] ?>" <?= $ogGroupId===(int)$g['id']?'selected':'' ?>><?= e($g['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit">Показать</button>
    </form>
    <?php if ($ogGroupId): ?>
      <?php if (!$groupOverall): ?>
        <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c0-3.2 2.4-5.5 5.5-5.5s5.5 2.3 5.5 5.5"/><path d="M16 5.6a3.2 3.2 0 0 1 0 5.4M17.5 13.6c2.1.7 3.5 2.6 3.5 4.9"/></svg></div><p>В группе нет студентов</p></div>
      <?php else: ?>
        <div class="table-wrap"><table class="table">
          <thead><tr><th>Студент</th><th>Попыток</th><th>Средний %</th><th>Динамика</th></tr></thead>
          <tbody>
          <?php foreach ($groupOverall as $r):
              $pct = $r['avg_pct'] !== null ? (float)$r['avg_pct'] : 0;
              $cls = 'bar-'.substr(pct_class($r['avg_pct']!==null?$pct:null), 4);
          ?>
            <tr>
              <td><b><?= e($r['full_name']) ?></b> <small class="muted"><?= e($r['login']) ?></small></td>
              <td><?= (int)$r['attempts'] ?></td>
              <td><b class="pct-badge <?= pct_class($r['avg_pct']!==null?$pct:null) ?>"><?= $r['avg_pct']!==null?e($r['avg_pct']).'%':'—' ?></b></td>
              <td style="min-width:140px">
                <div class="bar-wrap"><div class="bar-fill <?= $cls ?>" style="width:<?= max(0,min(100,$pct)) ?>%"></div></div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <section class="stats-section">
    <header class="stats-card-head">
      <h2>Топ-5 популярных тестов</h2>
      <p class="muted">По количеству завершённых попыток</p>
    </header>
    <?php if (!$topTests): ?>
      <div class="empty-state"><div class="empty-icon"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4z"/><path d="M7 6H4a3 3 0 0 0 3 4M17 6h3a3 3 0 0 1-3 4"/></svg></div><p>Тестов пока нет</p></div>
    <?php else: ?>
      <div class="table-wrap"><table class="table">
        <thead><tr><th>#</th><th>Тест</th><th>Предмет</th><th>Попыток</th></tr></thead>
        <tbody>
        <?php foreach ($topTests as $i => $t): ?>
          <tr>
            <td><span class="rank-badge rank-<?= min(3,$i+1) ?>"><?= $i+1 ?></span></td>
            <td><b><?= e($t['title']) ?></b></td>
            <td><?= e($t['subject_name']) ?></td>
            <td><b><?= (int)$t['attempts'] ?></b></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </section>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
<script src="<?= BASE_URL ?>/style/js/stats.js"></script>