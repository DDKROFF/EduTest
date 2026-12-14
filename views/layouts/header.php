<?php
$isPublic = !Auth::check();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if ($isPublic): ?>
  <meta name="robots" content="index, follow">
<?php else: ?>
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
<?php endif; ?>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%234f46e5'/%3E%3Cpath d='M18 33.5 28 43 46 23' fill='none' stroke='white' stroke-width='6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
<title><?= e($title ?? 'Платформа онлайн-тестов') ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/style/css/style.css">
</head>
<body>
