<?php
define('BASE_URL', rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])), '/'));
define('UPLOAD_DIR', __DIR__ . '/../uploads/questions/');
define('UPLOAD_URL', BASE_URL . '/uploads/questions/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);
date_default_timezone_set('Europe/Moscow');