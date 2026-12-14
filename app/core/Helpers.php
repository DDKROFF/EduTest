<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }

function redirect($url) { header('Location: ' . $url); exit; }

function url($route, $params = []) {
    $q = array_merge(['r' => $route], $params);
    return BASE_URL . '/index.php?' . http_build_query($q);
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf() {
    if (!isset($_POST['_csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'])) {
        http_response_code(403); die('CSRF validation failed');
    }
}

function flash($key, $msg = null) {
    if ($msg === null) {
        $v = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $v;
    }
    $_SESSION['flash'][$key] = $msg;
}

function flash_error($msg = null) { return flash('_err', $msg); }
function flash_ok($msg = null)    { return flash('_ok', $msg); }
function pie_slice_path(float $cx, float $cy, float $r, float $startAngle, float $endAngle): ?string {
    $span = $endAngle - $startAngle;
    if ($span >= 359.999) return null;
    $sr = deg2rad($startAngle - 90);
    $er = deg2rad($endAngle - 90);
    $x1 = $cx + $r * cos($sr);
    $y1 = $cy + $r * sin($sr);
    $x2 = $cx + $r * cos($er);
    $y2 = $cy + $r * sin($er);
    $large = $span > 180 ? 1 : 0;
    return sprintf(
        'M %.2f %.2f L %.2f %.2f A %.2f %.2f 0 %d 1 %.2f %.2f Z',
        $cx, $cy, $x1, $y1, $r, $r, $large, $x2, $y2
    );
}
function pct_class(?float $pct): string {
    if ($pct === null) return 'pct-none';
    if ($pct >= 80) return 'pct-green';
    if ($pct >= 60) return 'pct-blue';
    if ($pct >= 40) return 'pct-amber';
    return 'pct-red';
}