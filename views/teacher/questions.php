<?php include __DIR__ . '/../layouts/header.php'; include __DIR__ . '/../layouts/nav.php'; ?>
<main class="container">
  <p class="back-link"><a href="<?= url('teacher') ?>">← Назад</a></p>
  <div class="page-head">
    <div>
      <h1><?= e($test['title']) ?></h1>
      <p class="muted subtitle">Вопросы теста</p>
    </div>
  </div>
  <?php if ($m=flash_ok()): ?><div class="alert alert-ok"><?= e($m) ?></div><?php endif; ?>
  <?php if ($e=flash_error()): ?><div class="alert alert-err"><?= e($e) ?></div><?php endif; ?>

  <div class="card">
    <h2>Новый вопрос</h2>
    <form method="post" action="<?= url('teacher/question/create') ?>" enctype="multipart/form-data" id="qform">
      <?= csrf_field() ?>
      <input type="hidden" name="test_id" value="<?= (int)$test['id'] ?>">
      <div class="form-grid">
        <label>Тип
          <select name="type" id="qtype" onchange="renderAnswerFields()">
            <option value="single">Одиночный</option>
            <option value="multiple">Множественный</option>
            <option value="matching">Соответствие</option>
          </select>
        </label>
        <label>Баллы за вопрос <input type="number" name="points" step="0.01" value="1" min="0"></label>
        <label class="full">Текст вопроса <textarea name="text" rows="2" required></textarea></label>
        <label class="full">Картинка (jpg/png/gif/webp) <input type="file" name="image" accept="image/*"></label>
      </div>
      <div id="answers-container"></div>
      <button type="button" class="btn btn-ghost" onclick="addAnswer()">+ Добавить вариант</button>
      <button type="submit" class="btn btn-primary">Создать вопрос</button>
    </form>
  </div>

  <div class="section-head">
    <h2>Существующие вопросы <span class="q-count-badge"><?= count($questions) ?></span></h2>
  </div>
  <?php foreach ($questions as $q): ?>
    <div class="card question-card">
      <form method="post" action="<?= url('teacher/question/update') ?>" enctype="multipart/form-data" class="form-vertical">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
        <div class="form-grid">
          <label class="full">Вопрос <textarea name="text" rows="2" required><?= e($q['text']) ?></textarea></label>
          <label>Баллы <input type="number" name="points" step="0.01" value="<?= e($q['points']) ?>"></label>
          <label>Тип: <b><?= e($q['type']) ?></b></label>
          <label class="full">Новая картинка <input type="file" name="image" accept="image/*"></label>
        </div>
        <?php if ($q['image']): ?>
          <img class="q-img" src="<?= UPLOAD_URL . e($q['image']) ?>" alt="">
        <?php endif; ?>
        <button class="btn btn-primary" type="submit">Сохранить</button>
      </form>

      <div class="answers">
        <h4>Ответы:</h4>
        <ul>
        <?php foreach ($q['answers'] as $a): ?>
          <li>
            <?php if ($q['type']==='matching'): ?>
              <?= e($a['text']) ?> → <?= e($a['match_key']) ?>
            <?php else: ?>
              <?= e($a['text']) ?> <?= $a['is_correct']?'<span class="badge badge-ok">✓</span>':'' ?>
            <?php endif; ?>
            (<?= e($a['points']) ?>)
            <form method="post" action="<?= url('teacher/answer/delete') ?>" style="display:inline">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
              <button class="btn btn-danger btn-sm">×</button>
            </form>
          </li>
        <?php endforeach; ?>
        </ul>

        <form method="post" action="<?= url('teacher/answer/add') ?>" class="form-row">
          <?= csrf_field() ?>
          <input type="hidden" name="question_id" value="<?= (int)$q['id'] ?>">
          <?php if ($q['type']==='matching'): ?>
            <input type="text" name="left" placeholder="Левая часть" required>
            <input type="text" name="right" placeholder="Правая часть" required>
          <?php else: ?>
            <input type="text" name="text" placeholder="Вариант ответа" required>
            <label class="checkbox"><input type="checkbox" name="correct" value="1"> Верный</label>
          <?php endif; ?>
          <input type="number" name="points" step="0.01" value="1" style="width:90px">
          <button class="btn btn-ghost btn-sm" type="submit">+ Добавить</button>
        </form>
      </div>

      <form method="post" action="<?= url('teacher/question/delete') ?>" onsubmit="return confirm('Удалить вопрос?')">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
        <button class="btn btn-danger btn-sm">Удалить вопрос</button>
      </form>
    </div>
  <?php endforeach; ?>
</main>
<script>
let answerCounter = 0;
function renderAnswerFields() {
  document.getElementById('answers-container').innerHTML = '';
  answerCounter = 0;
  addAnswer(); addAnswer();
}
function addAnswer() {
  const type = document.getElementById('qtype').value;
  const box = document.getElementById('answers-container');
  const i = answerCounter++;
  const row = document.createElement('div');
  row.className = 'answer-row';
  if (type === 'matching') {
    row.innerHTML = `
      <input type="text" name="answers[${i}][left]" placeholder="Левая часть" required>
      <input type="text" name="answers[${i}][right]" placeholder="Правая часть" required>
      <input type="number" name="answers[${i}][points]" step="0.01" value="1" style="width:90px">
      <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentNode.remove()">×</button>`;
  } else {
    row.innerHTML = `
      <input type="text" name="answers[${i}][text]" placeholder="Вариант ответа" required>
      <label class="checkbox"><input type="checkbox" name="answers[${i}][correct]" value="1"> Верный</label>
      <input type="number" name="answers[${i}][points]" step="0.01" value="1" style="width:90px">
      <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentNode.remove()">×</button>`;
  }
  box.appendChild(row);
}
renderAnswerFields();
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>