<?php
declare(strict_types=1);

define('HS_ROOT', dirname(__DIR__));

$configFile = getenv('HS_CONFIG_FILE') ?: HS_ROOT . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Site is not configured yet: copy config/config.example.php to config/config.php.\n";
    exit;
}
$GLOBALS['HS_CONFIG'] = require $configFile;

if (!empty($GLOBALS['HS_CONFIG']['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}
date_default_timezone_set('Asia/Dhaka');
mb_internal_encoding('UTF-8');

require HS_ROOT . '/app/helpers.php';
require HS_ROOT . '/app/db.php';
require HS_ROOT . '/app/images.php';
require HS_ROOT . '/app/content.php';
require HS_ROOT . '/app/site.php';
require HS_ROOT . '/app/seo.php';
require HS_ROOT . '/app/api.php';
require HS_ROOT . '/app/admin.php';
