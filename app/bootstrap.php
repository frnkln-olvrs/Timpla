<?php
declare(strict_types=1);
define('ROOT', dirname(__DIR__));
date_default_timezone_set('UTC');
spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'Timpla\\')) {
        $file = ROOT . '/app/' . str_replace('\\', '/', substr($class, 7)) . '.php';
        if (is_file($file)) require $file;
    }
});
require ROOT . '/app/helpers.php';