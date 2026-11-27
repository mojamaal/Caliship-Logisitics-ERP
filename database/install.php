<?php
/**
 * Creates the `caliship` database, loads the schema and (optionally) the demo data.
 *
 *   php database/install.php            create DB + schema + demo data
 *   php database/install.php --no-demo  create DB + schema + reference data only (login: admin / admin123)
 *   php database/install.php --force    DROP the caliship database first and rebuild it
 *
 * This script only ever touches the `caliship` database. It never reads or changes `calipos` or `calimax`.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Run from the command line.'); }

require_once __DIR__ . '/../config/config.php';
$args = $argv ?? [];
$force = in_array('--force', $args, true);
$demo = !in_array('--no-demo', $args, true);

if (DB_NAME !== 'caliship') { fwrite(STDERR, "Refusing to run: DB_NAME is not 'caliship'.\n"); exit(1); }

$pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$exists = (bool) $pdo->query("SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'caliship'")->fetchColumn();
if ($exists) {
    $tables = (int) $pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'caliship'")->fetchColumn();
    if ($tables > 0 && !$force) { fwrite(STDERR, "Database 'caliship' already has $tables tables. Re-run with --force to rebuild it (all caliship data will be lost).\n"); exit(1); }
    if ($force) { $pdo->exec('DROP DATABASE `caliship`'); echo "Dropped existing caliship database.\n"; }
}

$sql = file_get_contents(__DIR__ . '/schema.sql');
$sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);
$sql = preg_replace('/^\s*--.*$/m', '', $sql);
$n = 0;
foreach (preg_split('/;\s*\n/', $sql) as $stmt) {
    $stmt = trim($stmt);
    if ($stmt === '') continue;
    $pdo->exec($stmt);
    $n++;
}
echo "Schema loaded ($n statements).\n";

require __DIR__ . '/seed_reference.php';   // chart of accounts, charge codes, workflows, settings, admin user
if ($demo) {
    require __DIR__ . '/seed_demo.php';
} else {
    echo "Done. Sign in with admin / admin123.\n";
}
