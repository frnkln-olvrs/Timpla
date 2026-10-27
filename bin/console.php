<?php
require dirname(__DIR__) . '/app/bootstrap.php';

use Timpla\DB;
use Timpla\Services\{Images, Recipes};

$command = $argv[1];
if ($command === 'migrate') {
    if (DB::one("SELECT COUNT n FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='recipes'")['n'] > 0) {
        exit(1);
    }
    DB::connection()->exec(file_get_contents(ROOT . '/database/schema.sql'));
    echo "Schema created.\n";
} elseif ($command === 'owner:create' || $command === 'owner:password') {
    $email = strtolower(trim($argv[2] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        fwrite(STDERR, "Provide a valid owner email address.\n");
        exit(1);
    }
    $password = getenv('TIMPLA_OWNER_PASSWORD');
    if (in_array('--password-stdin', $argv, true)) $password = rtrim(stream_get_contents(STDIN), "\r\n");
    if (!is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
        fwrite(STDERR, "Supply a unique 12–72 byte password via TIMPLA_OWNER_PASSWORD or --password-stdin. Never pass a password as an argument. See README for a hidden prompt.\n");
        exit(1);
    }
    unset($password);
    putenv('TIMPLA_OWNER_PASSWORD');
}
