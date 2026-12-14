<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="index, follow">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%234f46e5'/%3E%3Cpath d='M18 33.5 28 43 46 23' fill='none' stroke='white' stroke-width='6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
<title>Платформа онлайн-тестирования</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/style/css/style.css">
</head>
<body class="landing">

<header class="landing-nav">
  <a class="brand" href="<?= url('home') ?>">
    <span class="brand-mark" aria-hidden="true">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5l5 5L20 6.5"/></svg>
    </span>
    <span>Платформа для онлайн-тестов</span>
  </a>
  <nav class="landing-nav-links">
    <a href="#features">Возможности</a>
    <a href="#how">Как это работает</a>
    <a href="#roles">Роли</a>
    <a class="btn btn-primary btn-sm" href="<?= url('login') ?>">Войти</a>
  </nav>
</header>

<main>
<section class="hero">
  <div class="hero-inner">
    <span class="hero-badge">Кратко о нашем веб-ресурсе</span>
    <h1>Тесты, которые<br><span class="accent">работают за вас</span></h1>
    <p class="hero-lead">
      Традиционное офлайн-тестирование отнимает у преподавателей слишком много времени на печать бланков, ручную проверку и заполнение ведомостей.
      Платформа поможет вам перевести проверку знаний в онлайн формат. Преподаватель собирает тест, а система автоматически выдает студентам 
      индивидуальные вопросы, мгновенно проверяет ответы и формирует актуальную статистику успеваемости по группам.
    </p>
    <div class="hero-question" aria-label="Пример вопроса">
      <span class="hero-question-badge">Пример из банка</span>
      <p class="hero-question-text">Что означает аббревиатура PHP?</p>
      <p class="hero-question-answer">Personal Home Page</p>
    </div>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="<?= url('login') ?>">Войти в систему</a>
      <a class="btn btn-ghost btn-lg" href="#how">Узнать больше</a>
    </div>
  </div>
  <div class="hero-visual" aria-hidden="true">
    <div class="hero-card">
      <div class="hero-card-head">
        <span class="dot dot-red"></span>
        <span class="dot dot-amber"></span>
        <span class="dot dot-green"></span>
        <span class="hero-card-title">PHP: базовый тест</span>
      </div>
      <div class="hero-card-body">
        <div class="hero-q"><span class="hero-q-num">1</span> Что означает PHP?</div>
        <div class="hero-opt hero-opt-ok">✓ Personal Home Page</div>
        <div class="hero-opt">Preprocessor Hypertext</div>
        <div class="hero-opt">Private Hosting Protocol</div>
        <div class="hero-progress"><span style="width:75%"></span></div>
        <div class="hero-score">Баллы: 8 / 11 · 73%</div>
      </div>
    </div>
  </div>
</section>

<section id="features" class="features">
  <h2>Подробная информация</h2>
  <p class="features-lead">
    Система собирает тест в единый корпус знаний прямо в браузере: администратор управляет людьми,
    группами и предметами, преподаватель — тестами, банками и таймерами, студент — своим маршрутом
    до результата. Всё в одном минималистичном интерфейсе, без лишних вкладок и меню.
  </p>
  <div class="features-grid">
    <article class="feature">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2.5h8a2 2 0 0 1 2 2V17a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/></svg>
      </div>
      <h3>Банки вопросов</h3>
      <p>Загружайте десятки вопросов и задавайте, сколько случайных получит каждый студент — у всех будут уникальные варианты.</p>
    </article>
    <article class="feature">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8z"/></svg>
      </div>
      <h3>Автопроверка</h3>
      <p>Одиночный, множественный выбор и сопоставление. Баллы считаются мгновенно, без ручной проверки.</p>
    </article>
    <article class="feature">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 20v-6M12 20V6M18 20v-10M4 20h16"/></svg>
      </div>
      <h3>Аналитика</h3>
      <p>Успеваемость группы, средний процент по предмету, топ тестов и качество знаний — в реальном времени.</p>
    </article>
    <article class="feature">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
      </div>
      <h3>Безопасность</h3>
      <p>PDO, экранирование вывода, CSRF-токены, валидация загрузок и капча на входе. Готово к развёртыванию в XAMPP.</p>
    </article>
    <article class="feature">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c0-3.2 2.4-5.5 5.5-5.5s5.5 2.3 5.5 5.5"/><path d="M16 5.6a3.2 3.2 0 0 1 0 5.4M17.5 13.6c2.1.7 3.5 2.6 3.5 4.9"/></svg>
      </div>
      <h3>Группы и роли</h3>
      <p>Три роли, гибкое управление группами, предметами и назначением преподавателей.</p>
    </article>
    <article class="feature">
      <div class="feature-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2"/><path d="M9 2h6"/></svg>
      </div>
      <h3>Лимит по времени</h3>
      <p>Преподаватель задаёт время на прохождение — студент видит обратный отсчёт и авто-отправку.</p>
    </article>
  </div>
</section>

<section id="how" class="how">
  <h2>Как это работает</h2>
  <p class="how-lead">Три роли — один общий сценарий. Каждый шаг заканчивается понятным результатом.</p>
  <div class="how-grid">
    <div class="how-step">
      <span class="how-step-num">01</span>
      <div class="how-step-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3.2"/><path d="M12 2v3M12 19v3M5 5l2 2M17 17l2 2M2 12h3M19 12h3M5 19l2-2M17 7l2-2"/></svg>
      </div>
      <h3>Администратор</h3>
      <p>Создаёт группы и пользователей, закреплённые предметы и назначает преподавателя. Видит сводную статистику по всей системе.</p>
    </div>
    <div class="how-step">
      <span class="how-step-num">02</span>
      <div class="how-step-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L20 8l-4-4L4 16v4z"/><path d="m13.5 6.5 4 4"/></svg>
      </div>
      <h3>Преподаватель</h3>
      <p>Собирает тест, загружает банк вопросов с картинками, задаёт лимит по времени и параметры разбора. Смотрит статистику по своим тестам.</p>
    </div>
    <div class="how-step">
      <span class="how-step-num">03</span>
      <div class="how-step-icon">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5L2 9z"/><path d="M6 11v4c0 1.8 2.7 3.5 6 3.5s6-1.7 6-3.5v-4"/><path d="M22 9v5"/></svg>
      </div>
      <h3>Студент</h3>
      <p>Выбирает предмет, проходит тест (виджет показывает ответы и отсчёт времени) и сразу видит баллы и разбор ответов.</p>
    </div>
  </div>
</section>

<section id="roles" class="roles">
  <h2>Для каждого — своё</h2>
  <p class="roles-lead">Три роли — три сценария использования в одной системе</p>
  <div class="roles-grid">
    <div class="role-card">
      <div class="role-icon">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5L2 9z"/><path d="M6 11v4c0 1.8 2.7 3.5 6 3.5s6-1.7 6-3.5v-4"/><path d="M22 9v5"/></svg>
      </div>
      <h3>Студент</h3>
      <ul>
        <li>Личный кабинет с предметами</li>
        <li>Прохождение тестов</li>
        <li>История результатов</li>
      </ul>
    </div>
    <div class="role-card role-card-accent">
      <div class="role-icon">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L20 8l-4-4L4 16v4z"/><path d="m13.5 6.5 4 4"/></svg>
      </div>
      <h3>Преподаватель</h3>
      <ul>
        <li>Создание тестов и банков вопросов</li>
        <li>Три типа вопросов, картинки</li>
        <li>Лимит по времени, баллы за ответы</li>
        <li>Статистика по своим предметам</li>
      </ul>
    </div>
    <div class="role-card">
      <div class="role-icon">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3.2"/><path d="M12 2v3M12 19v3M5 5l2 2M17 17l2 2M2 12h3M19 12h3M5 19l2-2M17 7l2-2"/></svg>
      </div>
      <h3>Администратор</h3>
      <ul>
        <li>Полный контроль пользователей</li>
        <li>Группы и предметы</li>
        <li>Сводные отчёты</li>
      </ul>
    </div>
  </div>
</section>

<section class="cta">
  <h2>Готовы начать?</h2>
  <p>Войдите под своей учётной записью которую вам выдал администратор и продолжите работу.</p>
  <a class="btn btn-primary btn-lg" href="<?= url('login') ?>">Войти в систему</a>
</section>
</main>

<footer class="footer">Платформа онлайн-тестирования</footer>

<script src="<?= BASE_URL ?>/style/js/app.js"></script>
</body>
</html>
