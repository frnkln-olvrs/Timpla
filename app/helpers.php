<?php

declare(strict_types=1);
function config(string $key): mixed
{
    return $GLOBALS['config'][$key] ?? null;
}
function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function base_path(): string
{
    return rtrim((string)parse_url(config('base_url'), PHP_URL_PATH), '/');
}
function url(string $path = ''): string
{
    return rtrim(config('base_url'), '/') . '/' . ltrim($path, '/');
}
function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_valid(?string $value): bool
{
    return isset($_SESSION['csrf']) && is_string($value) && hash_equals($_SESSION['csrf'], $value);
}
function require_csrf(): void
{
    if (!csrf_valid($_POST['csrf'] ?? null)) abort(419, 'Your form expired. Reload the page and try again.');
}
function abort(int $code = 404, string $message = 'That page is not available.'): never
{
    http_response_code($code);
    view('error', ['title' => $code . ' • Timpla', 'message' => $message, 'code' => $code, 'private' => true]);
    exit;
}
function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}
function view(string $name, array $vars = []): void
{
    extract($vars);
    $settings = Timpla\DB::settings();
    require ROOT . '/app/Views/layout.php';
}
function slugify(string $value): string
{
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $ascii === false ? $value : $ascii), '-'));
    return substr($slug, 0, 170) ?: 'recipe';
}
function total_time(array $r): int
{
    return (int)$r['prep_minutes'] + (int)$r['cook_minutes'] + (int)$r['rest_minutes'];
}
