<?php

declare(strict_types=1);
if (!getenv('TIMPLA_CONFIG')) {
    fwrite(STDERR, "Set TIMPLA_CONFIG to a dedicated test database configuration.\n");
    exit(1);
}
require dirname(__DIR__) . '/app/bootstrap.php';

use Timpla\DB;
use Timpla\Services\{Auth, Recipes, Images};

$count = 0;
$created = [];
$image = null;
function verify(bool $ok, string $label): void
{
    global $count;
    if (!$ok) throw new RuntimeException($label);
    $count++;
    echo "PASS $label\n";
}
