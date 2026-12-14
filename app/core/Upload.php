<?php
class Upload {
    public static function image(?array $file): ?string {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        if ($file['error'] !== UPLOAD_ERR_OK) throw new Exception('Ошибка загрузки файла');
        if ($file['size'] > MAX_UPLOAD_SIZE) throw new Exception('Файл слишком большой');
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!isset($allowed[$mime])) throw new Exception('Недопустимый тип файла');
        $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0775, true);
        if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
            throw new Exception('Не удалось сохранить файл');
        }
        return $name;
    }
    public static function delete(?string $name) {
        if ($name && is_file(UPLOAD_DIR . $name)) @unlink(UPLOAD_DIR . $name);
    }
}