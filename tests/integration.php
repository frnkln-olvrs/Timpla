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
    $r = Recipes::blank();
    $r['title'] = 'Integration sample';
    $r['description'] = 'Private sample';
    $r['groups'] = [['name' => 'First group', 'items' => [['name' => 'Garlic', 'quantity' => 1.5, 'unit' => 'cloves', 'note' => 'minced']]], ['name' => 'Second group', 'items' => [['name' => 'Salt', 'quantity' => null, 'unit' => '', 'note' => '', 'amount_text' => 'to taste']]]];
    $r['steps'] = [['title' => 'First', 'body' => 'Mix.', 'image_id' => null, 'image_alt' => '', 'timer_seconds' => 60], ['title' => 'Second', 'body' => 'Serve.', 'image_id' => null, 'image_alt' => '', 'timer_seconds' => 0]];
    $id = Recipes::save($r, null, 0);
    echo "$count integration checks passed.\n";
} finally {
    foreach (array_reverse($created) as $id) DB::query('DELETE FROM recipes WHERE id=?', [$id]);
    if ($image) {
        $a = DB::one('SELECT * FROM image_assets WHERE id=?', [$image]);
        DB::query('DELETE FROM image_assets WHERE id=?', [$image]);
    }
}
