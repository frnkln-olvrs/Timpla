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
$configPath = getenv('TIMPLA_CONFIG') ?: ROOT . '/config/config.php';
if (!is_file($configPath)) {
    if (PHP_SAPI === 'cli') { fwrite(STDERR, "Copy config/config.example.php to config/config.php and configure your database\n"); exit(1); }
    http_response_code(503); exit('Timpla needs configuration. See README.md for the private command-line setup.');
}