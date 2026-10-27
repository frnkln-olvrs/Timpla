<?php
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
