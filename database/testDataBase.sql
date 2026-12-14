SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `edutest` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `edutest`;

DROP TABLE IF EXISTS `attempt_answers`;
DROP TABLE IF EXISTS `attempt_questions`;
DROP TABLE IF EXISTS `attempts`;
DROP TABLE IF EXISTS `answers`;
DROP TABLE IF EXISTS `questions`;
DROP TABLE IF EXISTS `tests`;
DROP TABLE IF EXISTS `subjects`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `groups`;

CREATE TABLE `groups` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `login` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `role` ENUM('admin','teacher','student') NOT NULL,
  `group_id` INT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `photo` MEDIUMBLOB NULL,
  `photo_mime` VARCHAR(64) NULL,
  `photo_updated_at` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`group_id`) REFERENCES `groups`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `subjects` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `teacher_id` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`teacher_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `subject_id` INT NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NULL,
  `use_bank` TINYINT(1) DEFAULT 0,
  `bank_count` INT DEFAULT 0,
  `is_hidden` TINYINT(1) DEFAULT 0,
  `allow_review` TINYINT(1) NOT NULL DEFAULT 1,
  `time_limit` INT NOT NULL DEFAULT 0,
  `created_by` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`subject_id`) REFERENCES `subjects`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `questions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `test_id` INT NOT NULL,
  `text` TEXT NOT NULL,
  `type` ENUM('single','multiple','matching') NOT NULL,
  `image` VARCHAR(255) NULL,
  `points` DECIMAL(6,2) DEFAULT 1,
  `sort_order` INT DEFAULT 0,
  FOREIGN KEY (`test_id`) REFERENCES `tests`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `answers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question_id` INT NOT NULL,
  `text` TEXT NOT NULL,
  `match_key` TEXT NULL,
  `is_correct` TINYINT(1) DEFAULT 0,
  `points` DECIMAL(6,2) DEFAULT 1,
  `sort_order` INT DEFAULT 0,
  FOREIGN KEY (`question_id`) REFERENCES `questions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `attempts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `test_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `started_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `finished_at` TIMESTAMP NULL,
  `score` DECIMAL(8,2) DEFAULT 0,
  `max_score` DECIMAL(8,2) DEFAULT 0,
  `status` ENUM('in_progress','graded') DEFAULT 'in_progress',
  FOREIGN KEY (`test_id`) REFERENCES `tests`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `attempt_questions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `attempt_id` INT NOT NULL,
  `question_id` INT NOT NULL,
  `sort_order` INT DEFAULT 0,
  FOREIGN KEY (`attempt_id`) REFERENCES `attempts`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`question_id`) REFERENCES `questions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `attempt_answers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `attempt_id` INT NOT NULL,
  `question_id` INT NOT NULL,
  `answer_data` TEXT NULL,
  `points_earned` DECIMAL(8,2) DEFAULT 0,
  FOREIGN KEY (`attempt_id`) REFERENCES `attempts`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`question_id`) REFERENCES `questions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `groups` (`id`,`name`) VALUES
(1,'ИС4'),
(2,'ИС3'),
(3,'ИП4'),
(4,'ИП3');

INSERT INTO `users` (`id`,`login`,`password_hash`,`full_name`,`role`,`group_id`,`is_active`) VALUES
(1,'admin',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Администратор',                'admin',  NULL, 1),
(2,'t_php',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Иванов Иван Иванович',         'teacher',NULL, 1),
(3,'t_is',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Петрова Анна Сергеевна',       'teacher',NULL, 1),
(4,'s_is4_1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Сидоров Алексей Викторович',   'student',1,    1),
(5,'s_is4_2','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Кузнецова Мария Сергеевна',    'student',1,    1),
(6,'s_is3_1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Попов Дмитрий Андреевич',      'student',2,    1),
(7,'s_is3_2','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Смирнова Ольга Игоревна',      'student',2,    1),
(8,'s_ip4_1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Волков Никита Павлович',       'student',3,    1),
(9,'s_ip4_2','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Морозова Анна Дмитриевна',     'student',3,    1),
(10,'s_ip3_1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Лебедев Иван Алексеевич',      'student',4,    1),
(11,'s_ip3_2','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Новикова Елена Владимировна',  'student',4,    1);

INSERT INTO `subjects` (`id`,`name`,`teacher_id`) VALUES
(1,'09.01 (PHP)',2),
(2,'Информационные системы',3);

INSERT INTO `tests` (`id`,`subject_id`,`title`,`description`,`use_bank`,`bank_count`,`is_hidden`,`allow_review`,`time_limit`,`created_by`) VALUES
(1,1,'PHP: базовый тест','Банк из 10 вопросов, студенту достаются 5 случайных. Время на прохождение — 10 минут.',1,5,0,1,10,2),
(2,2,'Информационные системы: базовый тест','Банк из 10 вопросов, студенту достаются 5 случайных. Время на прохождение — 15 минут.',1,5,0,1,15,3);

INSERT INTO `questions` (`id`,`test_id`,`text`,`type`,`points`,`sort_order`) VALUES
(1,1,'Что означает аббревиатура PHP?','single',1,0),
(2,1,'Какой тег открывает PHP-код?','single',1,1),
(3,1,'Какие типы данных есть в PHP?','multiple',1,2),
(4,1,'Какие циклы существуют в PHP?','multiple',1,3),
(5,1,'Какой оператор используется для конкатенации строк в PHP?','single',1,4),
(6,1,'Сопоставьте функцию и её назначение','matching',1,5),
(7,1,'Какой суперглобальный массив содержит данные POST-запроса?','single',1,6),
(8,1,'Какие операторы сравнения есть в PHP?','multiple',1,7),
(9,1,'Что делает функция isset()?','single',1,8),
(10,1,'Сопоставьте оператор и его назначение','matching',1,9),
(11,2,'Что такое информационная система?','single',1,0),
(12,2,'Какие виды информационных систем бывают?','multiple',1,1),
(13,2,'Что такое СУБД?','single',1,2),
(14,2,'Какие модели данных существуют?','multiple',1,3),
(15,2,'Что означает SQL?','single',1,4),
(16,2,'Сопоставьте тип ИС и её назначение','matching',1,5),
(17,2,'Что такое первичный ключ?','single',1,6),
(18,2,'Какие операции относятся к CRUD?','multiple',1,7),
(19,2,'Что такое нормализация БД?','single',1,8),
(20,2,'Сопоставьте команду SQL и её назначение','matching',1,9);

INSERT INTO `answers` (`id`,`question_id`,`text`,`match_key`,`is_correct`,`points`,`sort_order`) VALUES
(1,1,'Personal Home Page',NULL,1,1,0),
(2,1,'Preprocessor Hypertext',NULL,0,1,1),
(3,1,'Private Hosting Protocol',NULL,0,1,2),
(4,1,'Program Hypertext Platform',NULL,0,1,3),

(5,2,'<php>',NULL,0,1,0),
(6,2,'<?php',NULL,1,1,1),
(7,2,'<script php>',NULL,0,1,2),
(8,2,'<%php%>',NULL,0,1,3),

(9,3,'int',NULL,1,1,0),
(10,3,'string',NULL,1,1,1),
(11,3,'array',NULL,1,1,2),
(12,3,'table',NULL,0,1,3),
(13,3,'boolean',NULL,1,1,4),

(14,4,'for',NULL,1,1,0),
(15,4,'while',NULL,1,1,1),
(16,4,'foreach',NULL,1,1,2),
(17,4,'repeat',NULL,0,1,3),
(18,4,'loop',NULL,0,1,4),

(19,5,'+',NULL,0,1,0),
(20,5,'.',NULL,1,1,1),
(21,5,'&',NULL,0,1,2),
(22,5,'||',NULL,0,1,3),

(23,6,'strlen','длина строки',0,1,0),
(24,6,'count','количество элементов массива',0,1,1),
(25,6,'str_replace','замена в строке',0,1,2),
(26,6,'implode','объединение массива в строку',0,1,3),

(27,7,'$_GET',NULL,0,1,0),
(28,7,'$_POST',NULL,1,1,1),
(29,7,'$_SESSION',NULL,0,1,2),
(30,7,'$_COOKIE',NULL,0,1,3),

(31,8,'==',NULL,1,1,0),
(32,8,'===',NULL,1,1,1),
(33,8,'!=',NULL,1,1,2),
(34,8,'= (присваивание)',NULL,0,1,3),
(35,8,'=> (массив)',NULL,0,1,4),

(36,9,'Проверяет, установлена ли переменная',NULL,1,1,0),
(37,9,'Удаляет переменную',NULL,0,1,1),
(38,9,'Возвращает тип переменной',NULL,0,1,2),
(39,9,'Создаёт переменную',NULL,0,1,3),

(40,10,'.=','конкатенация с присваиванием',0,1,0),
(41,10,'+=','сложение с присваиванием',0,1,1),
(42,10,'==','сравнение',0,1,2),
(43,10,'===','строгое сравнение',0,1,3),

(44,11,'Совокупность содержащейся в базах данных информации и обеспечивающих её обработку информационных технологий и технических средств',NULL,1,1,0),
(45,11,'Только программное обеспечение',NULL,0,1,1),
(46,11,'Только аппаратное обеспечение',NULL,0,1,2),
(47,11,'Набор файлов на диске',NULL,0,1,3),

(48,12,'ERP',NULL,1,1,0),
(49,12,'CRM',NULL,1,1,1),
(50,12,'CMS',NULL,1,1,2),
(51,12,'HTML',NULL,0,1,3),
(52,12,'PDF',NULL,0,1,4),

(53,13,'Система управления базами данных',NULL,1,1,0),
(54,13,'Система управления байтами данных',NULL,0,1,1),
(55,13,'Сервер удобных баз данных',NULL,0,1,2),
(56,13,'Сборник условных баз данных',NULL,0,1,3),

(57,14,'Реляционная',NULL,1,1,0),
(58,14,'Иерархическая',NULL,1,1,1),
(59,14,'Сетевая',NULL,1,1,2),
(60,14,'Линейная',NULL,0,1,3),
(61,14,'Квадратичная',NULL,0,1,4),

(62,15,'Structured Query Language',NULL,1,1,0),
(63,15,'Simple Query Logic',NULL,0,1,1),
(64,15,'System Quality Language',NULL,0,1,2),
(65,15,'Standard Query Loader',NULL,0,1,3),

(66,16,'ERP','управление ресурсами предприятия',0,1,0),
(67,16,'CRM','управление взаимоотношениями с клиентами',0,1,1),
(68,16,'CMS','управление контентом',0,1,2),
(69,16,'WMS','управление складом',0,1,3),

(70,17,'Поле, однозначно идентифицирующее запись',NULL,1,1,0),
(71,17,'Первое поле таблицы',NULL,0,1,1),
(72,17,'Ключ шифрования',NULL,0,1,2),
(73,17,'Пароль администратора',NULL,0,1,3),

(74,18,'Create',NULL,1,1,0),
(75,18,'Read',NULL,1,1,1),
(76,18,'Update',NULL,1,1,2),
(77,18,'Delete',NULL,1,1,3),
(78,18,'Execute',NULL,0,1,4),

(79,19,'Процесс устранения избыточности данных',NULL,1,1,0),
(80,19,'Добавление новых таблиц',NULL,0,1,1),
(81,19,'Резервное копирование',NULL,0,1,2),
(82,19,'Удаление всех данных',NULL,0,1,3),

(83,20,'SELECT','выборка данных',0,1,0),
(84,20,'INSERT','добавление данных',0,1,1),
(85,20,'UPDATE','обновление данных',0,1,2),
(86,20,'DELETE','удаление данных',0,1,3);

INSERT INTO `attempts`
(`id`,`test_id`,`student_id`,`started_at`,`finished_at`,`score`,`max_score`,`status`) VALUES
( 1,1, 4,'2025-01-10 09:00:00','2025-01-10 09:15:00',10,11,'graded'), 
( 2,1, 5,'2025-01-10 09:20:00','2025-01-10 09:35:00', 7,11,'graded'), 
( 3,1, 6,'2025-01-10 10:00:00','2025-01-10 10:14:00', 5,11,'graded'), 
( 4,1, 7,'2025-01-10 10:15:00','2025-01-10 10:30:00', 3,11,'graded'),
( 5,1, 8,'2025-01-11 09:00:00','2025-01-11 09:14:00', 9,11,'graded'), 
( 6,1, 9,'2025-01-11 09:15:00','2025-01-11 09:30:00', 8,11,'graded'), 
( 7,1,10,'2025-01-11 10:00:00','2025-01-11 10:14:00', 6,11,'graded'), 
( 8,1,11,'2025-01-11 10:15:00','2025-01-11 10:30:00', 4,11,'graded'),
( 9,2, 4,'2025-01-12 09:00:00','2025-01-12 09:15:00',10,10,'graded'), 
(10,2, 5,'2025-01-12 09:20:00','2025-01-12 09:34:00', 6,10,'graded'), 
(11,2, 6,'2025-01-12 10:00:00','2025-01-12 10:15:00', 4,10,'graded'), 
(12,2, 7,'2025-01-12 10:20:00','2025-01-12 10:34:00', 2,10,'graded'),
(13,2, 8,'2025-01-13 09:00:00','2025-01-13 09:14:00', 9,10,'graded'), 
(14,2, 9,'2025-01-13 09:20:00','2025-01-13 09:34:00', 7,10,'graded'), 
(15,2,10,'2025-01-13 10:00:00','2025-01-13 10:15:00', 5,10,'graded'), 
(16,2,11,'2025-01-13 10:20:00','2025-01-13 10:34:00', 3,10,'graded');

INSERT INTO `attempt_questions` (`attempt_id`, `question_id`, `sort_order`) VALUES
(1, 1, 0),
(1, 2, 1),
(1, 3, 2),
(1, 5, 3),
(1, 6, 4);

INSERT INTO `attempt_answers` (`attempt_id`, `question_id`, `answer_data`, `points_earned`) VALUES
(1, 1, '{"answer_ids":[1]}', 1),
(1, 2, '{"answer_ids":[6]}', 1),
(1, 3, '{"answer_ids":[9,10,11,13]}', 4),
(1, 5, '{"answer_ids":[20]}', 1),
(1, 6, '{"pairs":{"23":"длина строки","24":"количество элементов массива","25":"замена в строке","26":"неверный ответ"}}', 3);

SET FOREIGN_KEY_CHECKS = 1;