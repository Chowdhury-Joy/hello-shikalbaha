<?php
declare(strict_types=1);
// Database setup and upgrades, run from the command line (the deploy script and
// update-helloshikalbaha call it):  php tools/migrate.php
//  - empty database: creates the tables (database/schema.sql) and the starting content (database/seed.sql)
//  - then runs every database/migrations/*.sql file that has not run yet, in name order.
if (PHP_SAPI !== 'cli') {
    exit(1);
}
require dirname(__DIR__) . '/app/bootstrap.php';

function run_sql_file(string $file): void
{
    $sql = (string) file_get_contents($file);
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    foreach (preg_split('/;\s*(\r?\n|$)/', $sql) as $stmt) {
        if (trim($stmt) !== '') {
            db()->exec($stmt);
        }
    }
}

$dir = dirname(__DIR__) . '/database';
$hasTables = (bool) q_val("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'schema_migrations'");
if (!$hasTables) {
    echo "Empty database: creating tables and starting content\n";
    run_sql_file("$dir/schema.sql");
    run_sql_file("$dir/seed.sql");
}
$done = array_column(q_all('SELECT version FROM schema_migrations'), 'version');
$files = glob("$dir/migrations/*.sql") ?: [];
sort($files);
$ran = 0;
foreach ($files as $f) {
    $name = basename($f, '.sql');
    if (in_array($name, $done, true)) {
        continue;
    }
    echo "Running migration $name\n";
    run_sql_file($f);
    q('INSERT INTO schema_migrations (version) VALUES (?)', [$name]);
    $ran++;
}
echo $ran ? "Database up to date ($ran new)\n" : "Database up to date\n";
