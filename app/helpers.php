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
function json_data(mixed $value): string
{
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
}
function json_response(mixed $value): never
{
    header('Content-Type: application/json');
    header('Cache-Control: no-store');
    echo json_data($value);
    exit;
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
function image_url(?int $id, int $width = 1200): string
{
    return $id ? url('media/' . $id . '/' . $width) : url('assets/placeholder.jpg');
}
function icon(string $name): string
{
    return '<svg class="icon" aria-hidden="true"><use href="' . e(url('assets/icons.svg')) . '#' . e($name) . '"></use></svg>';
}
function field(string $label, string $name, mixed $value = '', string $type = 'text', string $attrs = ''): void
{
    echo '<label class="field"><span>' . e($label) . '</span><input type="' . e($type) . '" name="' . e($name) . '" value="' . e($value) . '" ' . $attrs . '></label>';
}
function textarea(string $label, string $name, mixed $value = '', int $rows = 3): void
{
    echo '<label class="field"><span>' . e($label) . '</span><textarea name="' . e($name) . '" rows="' . $rows . '">' . e($value) . '</textarea></label>';
}
