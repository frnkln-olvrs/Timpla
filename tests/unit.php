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