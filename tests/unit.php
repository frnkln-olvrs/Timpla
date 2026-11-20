<?php

declare(strict_types=1);
// Does not need configuration or a database.
require dirname(__DIR__) . '/app/Services/Quantity.php';
require dirname(__DIR__) . '/app/Services/Recipes.php';
require dirname(__DIR__) . '/app/helpers.php';

use Timpla\Services\{Quantity, Recipes};

$n = 0;
function check(bool $ok, string $label): void
{
    global $n;
    if (!$ok) throw new RuntimeException($label);
    $n++;
    echo "PASS $label\n";
}
check(Quantity::parse('1 1/2') === 1.5, 'mixed fractions');
check(Quantity::parse('1½') === 1.5, 'unicode mixed fractions');
check(abs(Quantity::parse('1/3') - 1 / 3) < 0.000001, 'thirds');
check(Quantity::parse('') === null, 'text amount has no numeric quantity');
foreach (['-1', '1/0', 'NaN'] as $bad) {
    try {
        Quantity::parse($bad);
        check(false, 'invalid ' . $bad);
    } catch (InvalidArgumentException $e) {
        check(true, 'reject ' . $bad);
    }
}
check(Quantity::format(1.5) === '1 1/2', 'readable mixed number');
check(Quantity::format(0.0) === '0', 'zero quantity');
check(count(Recipes::publicationErrors(Recipes::blank())) === 5, 'incomplete drafts cannot publish');
$r = Recipes::blank();
$r['title'] = 'Demo';
$r['description'] = 'Sample';
$r['cover_image_id'] = 1;
$r['groups'][0]['items'][0]['name'] = 'Salt';
$r['steps'][0]['body'] = 'Mix.';
check(Recipes::publicationErrors($r) === [], 'complete recipe passes publication requirements');
check(e('<script>"&') === '&lt;script&gt;&quot;&amp;', 'stored plain text is escaped');
$_SESSION = ['csrf' => 'abc'];
check(!csrf_valid('wrong'), 'CSRF rejects mismatch');
check(!csrf_valid(null), 'CSRF rejects missing token');
check(csrf_valid('abc'), 'CSRF accepts matching token');
echo "$n checks passed.\n";
