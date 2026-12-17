<?php
declare(strict_types=1);

function config(string $key, $default = null)
{
    $c = $GLOBALS['HS_CONFIG'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($c) || !array_key_exists($part, $c)) {
            return $default;
        }
        $c = $c[$part];
    }
    return $c;
}

/** HTML-escape. */
function e($v): string
{
    return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(string $path = ''): string
{
    return rtrim((string) config('base_url', ''), '/') . '/' . ltrim($path, '/');
}

function storage_path(string $path = ''): string
{
    $dir = rtrim((string) config('storage_dir', HS_ROOT . '/storage'), '/');
    return $dir . ($path === '' ? '' : '/' . ltrim($path, '/'));
}

function redirect(string $to, int $code = 303): never
{
    header('Location: ' . $to, true, $code);
    exit;
}

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Render a PHP view with variables. Returns the HTML. */
function view(string $name, array $vars = []): string
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require HS_ROOT . '/views/' . $name . '.php';
    return (string) ob_get_clean();
}

/** Bangla digits. */
function bn($v): string
{
    return strtr((string) $v, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
}

function ascii_digits(string $s): string
{
    return strtr($s, ['০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4', '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9']);
}

function strip_phone(string $s): string
{
    return (string) preg_replace('/[\s\-().]/u', '', trim(ascii_digits($s)));
}

/** Bangladeshi mobile -> 01XXXXXXXXX, or null. Same rules as site.js. */
function bd_mobile(string $s): ?string
{
    $d = (string) preg_replace('/^(\+|00)?880/', '0', strip_phone($s));
    return preg_match('/^01[3-9]\d{8}$/', $d) ? $d : null;
}

/** Email, Bangladeshi mobile or international number; null if none fits. Same rules as site.js. */
function contact_value(string $s): ?string
{
    $t = trim($s);
    if (str_contains($t, '@')) {
        return filter_var($t, FILTER_VALIDATE_EMAIL) ? $t : null;
    }
    if ($bd = bd_mobile($t)) {
        return $bd;
    }
    $d = strip_phone($t);
    return preg_match('/^(\+|00)\d{8,15}$/', $d) ? '+' . preg_replace('/^(\+|00)/', '', $d) : null;
}

/** 01850535107 -> ০১৮৫০-৫৩৫১০৭ */
function phone_display(string $p): string
{
    $p = preg_replace('/\D/', '', $p);
    if (strlen($p) === 11) {
        return bn(substr($p, 0, 5) . '-' . substr($p, 5));
    }
    return bn($p);
}

/** 01850535107 -> +8801850535107 */
function phone_tel(string $p): string
{
    $p = preg_replace('/\D/', '', $p);
    if (strlen($p) === 11 && $p[0] === '0') {
        return '+88' . $p;
    }
    return '+' . ltrim($p, '+');
}

function clean_text($v, int $max = 5000): string
{
    $s = trim((string) ($v ?? ''));
    $s = (string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s);
    return mb_substr($s, 0, $max);
}

function now_sql(): string
{
    return date('Y-m-d H:i:s');
}

function client_ip(): string
{
    if (config('trust_cloudflare', false) && !empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return (string) $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function ip_hash(): string
{
    return hash_hmac('sha256', client_ip(), (string) config('app_secret', 'x'));
}

function is_https(): bool
{
    if (($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    return ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
        || str_starts_with((string) config('base_url', ''), 'https://');
}

function fmt_time(?string $sql): string
{
    if (!$sql) {
        return '';
    }
    $t = strtotime($sql);
    return $t ? date('j M Y, g:i A', $t) : $sql;
}

function not_found(): never
{
    http_response_code(404);
    echo render_page('404');
    exit;
}
