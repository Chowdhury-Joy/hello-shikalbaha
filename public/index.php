<?php
declare(strict_types=1);

// Front controller: every request that is not a real file (styles, photos, videos) comes here.

// Local testing with `php -S`: let the built-in server send real files itself.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($file !== __DIR__ . '/' && is_file($file)) {
        return false;
    }
}

require dirname(__DIR__) . '/app/bootstrap.php';

header('X-Content-Type-Options: nosniff');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . ltrim(rawurldecode($path), '/');

// One address for search engines: www.helloshikalbaha.com -> helloshikalbaha.com.
$baseHost = strtolower((string) parse_url((string) config('base_url', ''), PHP_URL_HOST));
$reqHost = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
if ($baseHost !== '' && $reqHost === 'www.' . $baseHost && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    $qs = (string) ($_SERVER['QUERY_STRING'] ?? '');
    redirect(rtrim(base_url(''), '/') . (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/') . ($qs !== '' ? '?' . $qs : ''), 301);
}

try {
    if ($path === '/api/form') {
        api_form();
    }
    if ($path === '/api/problems') {
        api_problems();
    }
    if (preg_match('#^/media/problem/(\d+)/(before|after)\.jpg$#', $path, $m)) {
        media_problem((int) $m[1], $m[2]);
    }
    if (preg_match('#^/media/person/([^/]+)$#', $path, $m)) {
        media_person($m[1]);
    }
    if (preg_match('#^/media/news/([^/]+)$#', $path, $m)) {
        media_news($m[1]);
    }
    if (preg_match('#^/news/(\d+)(?:-([a-z0-9-]*))?/?$#', $path, $m)) {
        news_page((int) $m[1], $m[2] ?? '');
    }
    if ($path === '/sitemap.xml') {
        header('Content-Type: application/xml; charset=utf-8');
        echo sitemap_xml();
        exit;
    }
    if ($path === '/robots.txt') {
        header('Content-Type: text/plain; charset=utf-8');
        echo robots_txt();
        exit;
    }
    if ($path === '/admin' || str_starts_with($path, '/admin/')) {
        admin_dispatch($path);
    }
    // Old address of the home page keeps working but points search engines to "/".
    if ($path === '/index.html' || $path === '/index.php') {
        redirect('/', 301);
    }

    $key = page_key_for($path);
    if ($key === null) {
        not_found();
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        http_response_code(405);
        exit;
    }
    count_view($key);
    header('Content-Type: text/html; charset=utf-8');
    echo render_page($key);
} catch (Throwable $e) {
    error_log('Hello Shikalbaha: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
    }
    echo config('debug') ? (string) $e : 'Something went wrong. Please try again in a few minutes.';
}
