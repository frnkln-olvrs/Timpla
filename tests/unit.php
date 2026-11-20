<?php

declare(strict_types=1);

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
check(abs(Quantity::parse('1/3') - 1 / 3) < 0.333, 'thirds');
foreach (['-1', '1/0', 'NaN'] as $bad) {
    try {
        Quantity::parse($bad);
        check(false, 'invalid ' . $bad);
    } catch (InvalidArgumentException $e) {
        check(true, 'reject ' . $bad);
    }
}