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
try {
    $_SESSION = [];
    verify(!Auth::owner(), 'guest has no owner authorization');
    $_SESSION['owner_id'] = PHP_INT_MAX;
    verify(!Auth::owner(), 'nonexistent owner ID is not authorized');
    $_SESSION = [];
    echo "$count integration checks passed.\n";
} finally {
    foreach (array_reverse($created) as $id) DB::query('DELETE FROM recipes WHERE id=?', [$id]);
    if ($image) {
        $a = DB::one('SELECT * FROM image_assets WHERE id=?', [$image]);
        DB::query('DELETE FROM image_assets WHERE id=?', [$image]);
    }
}
