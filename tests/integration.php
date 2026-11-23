<?php

declare(strict_types=1);
/**
 * Run ONLY against an isolated MySQL test database with the schema installed:
 * TIMPLA_CONFIG=/absolute/path/test-config.php php tests/integration.php
 */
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
    $r['title'] = 'Integration <script> sample';
    $r['slug'] = 'test-' . bin2hex(random_bytes(6));
    $r['description'] = 'Private sample';
    $r['groups'] = [['name' => 'First group', 'items' => [['name' => 'Garlic', 'quantity' => 1.5, 'unit' => 'cloves', 'note' => 'minced', 'amount_text' => '']]], ['name' => 'Second group', 'items' => [['name' => 'Salt', 'quantity' => null, 'unit' => '', 'note' => '', 'amount_text' => 'to taste']]]];
    $r['steps'] = [['title' => 'First', 'body' => 'Mix.', 'image_id' => null, 'image_alt' => '', 'timer_seconds' => 60], ['title' => 'Second', 'body' => 'Serve.', 'image_id' => null, 'image_alt' => '', 'timer_seconds' => 0]];
    $id = Recipes::save($r, null, 0);
    $created[] = $id;
    verify(Recipes::find($r['slug']) === null, 'draft detail is private');
    verify(Recipes::catalog(['q' => $r['title']])['count'] === 0, 'draft excluded from public search');
    verify(Recipes::publishedIds([$id]) === [], 'draft excluded from public IDs API');
    $loaded = Recipes::find($id, true);
    verify($loaded['groups'][0]['name'] === 'First group' && $loaded['groups'][1]['name'] === 'Second group', 'ingredient group order persists');
    verify($loaded['steps'][0]['title'] === 'First' && $loaded['steps'][1]['title'] === 'Second', 'instruction order persists');
    verify((float)$loaded['groups'][0]['items'][0]['quantity'] === 1.5, 'fractional ingredient persists');
    $assetPath = ROOT . '/public/assets/placeholder.jpg';
    $image = Images::import($assetPath, filesize($assetPath));
    $loaded['cover_image_id'] = $image;
    Recipes::save($loaded, $id, (int)$loaded['version']);
    verify(!Images::accessible($image, false), 'draft image is inaccessible to guests');
    $loaded = Recipes::find($id, true);
    $loaded['status'] = 'published';
    Recipes::save($loaded, $id, (int)$loaded['version']);
    verify(Recipes::find($r['slug']) !== null, 'published detail is visible');
    verify(count(Recipes::publishedIds([$id])) === 1, 'published IDs API returns current recipe');
    verify(Images::accessible($image, false), 'published image can be served');
    $copy = Recipes::duplicate($id);
    $created[] = $copy;
    verify(Recipes::find($copy) === null, 'duplicate is a private draft');
    $loaded = Recipes::find($id, true);
    verify((int)Recipes::find($copy, true)['cover_image_id'] === $image, 'duplicate safely shares the image reference');
    try {
        Recipes::save($loaded, $id, 0);
        verify(false, 'stale update rejected');
    } catch (InvalidArgumentException $e) {
        verify(true, 'stale update rejected');
    }
    $before = Recipes::find($id, true);
    $bad = $before;
    $bad['tags'] = [PHP_INT_MAX];
    try {
        Recipes::save($bad, $id, (int)$before['version']);
        verify(false, 'invalid tag rolls back');
    } catch (PDOException $e) {
        verify(true, 'invalid tag rolls back');
    }
    $after = Recipes::find($id, true);
    verify($after['version'] === $before['version'] && count($after['groups']) === 2, 'failed save leaves recipe and children intact');
    $after['status'] = 'draft';
    Recipes::save($after, $id, (int)$after['version']);
    verify(!Images::accessible($image, false), 'unpublish immediately hides images with only draft references');
    verify(Recipes::related(Recipes::find($copy, true)) === [] || !in_array($id, array_column(Recipes::related(Recipes::find($copy, true)), 'id')), 'unpublished recipe excluded from related results');
    foreach (['<svg xmlns="http://www.w3.org/2000/svg"></svg>', "\xFF\xD8bad-data", "<?php echo 'not an image';"] as $bytes) {
        $tmp = tempnam(sys_get_temp_dir(), 'timpla-');
        file_put_contents($tmp, $bytes);
        try {
            Images::validate($tmp, strlen($bytes));
            verify(false, 'malformed image rejected');
        } catch (InvalidArgumentException $e) {
            verify(true, 'malformed image rejected');
        } finally {
            unlink($tmp);
        }
    }
    echo "$count integration checks passed.\n";
} finally {
    foreach (array_reverse($created) as $id) DB::query('DELETE FROM recipes WHERE id=?', [$id]);
    if ($image) {
        $a = DB::one('SELECT * FROM image_assets WHERE id=?', [$image]);
        DB::query('DELETE FROM image_assets WHERE id=?', [$image]);
        if ($a) foreach (['originals/' . $a['filename'], 'images/' . $a['filename'] . '-480.jpg', 'images/' . $a['filename'] . '-1200.jpg'] as $path) if (is_file(ROOT . '/storage/' . $path)) unlink(ROOT . '/storage/' . $path);
    }
}
