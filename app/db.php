<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            config('db.host', '127.0.0.1'),
            (int) config('db.port', 3306),
            config('db.name')
        );
        $pdo = new PDO($dsn, (string) config('db.user'), (string) config('db.pass'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET time_zone = '+06:00'");
    }
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function q_all(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

function q_one(string $sql, array $params = []): ?array
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

function q_val(string $sql, array $params = [])
{
    $v = q($sql, $params)->fetchColumn();
    return $v === false ? null : $v;
}

/** All settings as k => v, cached per request. */
function settings(): array
{
    static $all = null;
    if ($all === null) {
        $all = [];
        try {
            foreach (q_all('SELECT k, v FROM settings') as $r) {
                $all[$r['k']] = (string) $r['v'];
            }
        } catch (Throwable $e) {
            error_log('settings: ' . $e->getMessage());
        }
    }
    return $all;
}

function setting(string $k, string $default = ''): string
{
    $s = settings();
    return isset($s[$k]) && $s[$k] !== '' ? $s[$k] : $default;
}

function save_setting(string $k, string $v): void
{
    q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, $v]);
}

/**
 * Simple fixed-window rate limit. Returns true when the caller may go on.
 */
function rate_ok(string $bucket, int $max, int $windowSeconds): bool
{
    $since = date('Y-m-d H:i:s', time() - $windowSeconds);
    $n = (int) q_val('SELECT COUNT(*) FROM rate_hits WHERE ip_hash = ? AND bucket = ? AND created_at > ?', [ip_hash(), $bucket, $since]);
    if ($n >= $max) {
        return false;
    }
    q('INSERT INTO rate_hits (ip_hash, bucket, created_at) VALUES (?, ?, ?)', [ip_hash(), $bucket, now_sql()]);
    if (random_int(1, 50) === 1) {
        q('DELETE FROM rate_hits WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
        q('DELETE FROM login_attempts WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
    }
    return true;
}
