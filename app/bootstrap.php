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
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Copy config/config.example.php to config/config.php and configure your database.\n");
        exit(1);
    }
    http_response_code(503);
    exit('Timpla needs configuration. See README.md for the private command-line setup.');
}
$GLOBALS['config'] = require $configPath;
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT . '/storage/logs/php.log');
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Command failed. See storage/logs/php.log.\n");
        exit(1);
    }
    http_response_code(500);
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Timpla • Something went wrong</title><h1>Something went wrong</h1><p>Please try again. The owner can check the application log.</p></html>';
});
if (PHP_SAPI !== 'cli') {
    ini_set('session.use_strict_mode', '1');
    session_name(config('session_name'));
    session_set_cookie_params(['lifetime' => 0, 'path' => base_path() ?: '/', 'secure' => str_starts_with(config('base_url'), 'https://'), 'httponly' => true, 'samesite' => 'Lax']);
    if (!session_start()) throw new RuntimeException('Session storage is unavailable. Check PHP session.save_path.');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self' 'unsafe-inline'; script-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}
