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
}