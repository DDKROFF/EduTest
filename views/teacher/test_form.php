<?php
$isEdit = isset($test);
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/nav.php';
?>
<main class="container">
  <p class="back-link"><a href="<?= url('teacher') ?>">← Назад</a></p>
  <h1><?= $isEdit ? 'Редактирование теста' : 'Создание теста' ?></h1>
  <form class="card form-vertical" method="post" action="<?= $isEdit ? url('teacher/test/edit') : url('teacher/test/create') ?>">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$test['id'] ?>"><?php endif; ?>
    <label>Предмет
      <select name="subject_id" required <?= $isEdit ? 'disabled' : '' ?>>
        <?php foreach ($subjects as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= ($isEdit && $test['subject_id'] == $s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if ($isEdit): ?><input type="hidden" name="subject_id" value="<?= (int)$test['subject_id'] ?>"><?php endif; ?>
    </label>
    <label>Название <input type="text" name="title" required value="<?= e($test['title'] ?? '') ?>"></label>
    <label>Описание <textarea name="description" rows="3"><?= e($test['description'] ?? '') ?></textarea></label>
    <label class="checkbox">
      <input type="checkbox" name="use_bank" value="1" <?= !empty($test['use_bank']) ? 'checked' : '' ?>>
      Использовать банк вопросов
    </label>
    <label>Сколько вопросов задавать из банка
      <input type="number" name="bank_count" min="0" value="<?= (int)($test['bank_count'] ?? 0) ?>">
    </label>
    <label>Лимит времени (минуты, 0 — без ограничения)
      <input type="number" name="time_limit" min="0" max="600" value="<?= (int)($test['time_limit'] ?? 0) ?>">
      <span class="muted" style="font-weight:400;font-size:12px">Оставьте 0, если лимита быть не должно</span>
    </label>
    <label class="checkbox">
      <input type="checkbox" name="allow_review" value="1" <?= !isset($test['allow_review']) || !empty($test['allow_review']) ? 'checked' : '' ?>>
      Разрешить студентам просматривать разбор ответов после сдачи
    </label>
    <label class="checkbox">
      <input type="checkbox" name="is_hidden" value="1" <?= !empty($test['is_hidden']) ? 'checked' : '' ?>>
      Скрыть тест от студентов
    </label>
    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Сохранить' : 'Создать' ?></button>
  </form>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>