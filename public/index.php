<?php

declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

use Timpla\Controllers\{PublicController as Cookbook, OwnerController as Owner};
use Timpla\Services\{Auth, Images};

$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$base = base_path();
if ($base !== '' && str_starts_with($path, $base . '/')) $path = substr($path, strlen($base));
$path = '/' . trim($path, '/');
$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST'], true)) abort(405, 'Method not allowed.');
if ($method === 'POST' && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0 && empty($_POST) && empty($_FILES)) abort(413, 'This request exceeds the server upload limit. Go back and choose smaller images.');
if ($path === '/login') {
    Owner::login();
    exit;
}
if (str_starts_with($path, '/owner')) Auth::requireAuthenticated();
if ($method === 'POST') {
    if ($path === '/logout') {
        Auth::requireAuthenticated();
        require_csrf();
        Auth::logout();
        redirect('');
    } elseif ($path === '/guest') {
        require_csrf();
        $_SESSION['guest'] = true;
        redirect('recipes');
    } elseif ($path === '/owner/recipes/new') Owner::edit(null);
    elseif (preg_match('~^/owner/recipes/(\d+)/edit$~', $path, $m)) Owner::edit((int)$m[1]);
    elseif (preg_match('~^/owner/recipes/(\d+)/(publish|unpublish|duplicate|delete)$~', $path, $m)) Owner::action((int)$m[1], $m[2]);
    elseif ($path === '/owner/settings') Owner::settings();
    elseif ($path === '/owner/users') Owner::users();
    elseif ($path === '/owner/categories') Owner::taxonomy();
    else abort(405, 'Method not allowed.');
    exit;
}
if ($path === '/') Cookbook::home();
elseif ($path === '/recipes') Cookbook::gallery();
elseif (preg_match('~^/recipes/([a-z0-9-]+)$~', $path, $m)) Cookbook::detail($m[1]);
elseif ($path === '/api/recipes') Cookbook::api();
elseif ($path === '/favorites') view('favorites', ['title' => 'Your favorites • Timpla', 'private' => true]);
elseif ($path === '/shopping-list') view('shopping', ['title' => 'Shopping list • Timpla', 'private' => true]);
elseif ($path === '/about') view('about', ['title' => 'About the cook • Timpla']);
elseif ($path === '/owner') Owner::dashboard();
elseif ($path === '/owner/recipes/new') Owner::edit(null);
elseif (preg_match('~^/owner/recipes/(\d+)/edit$~', $path, $m)) Owner::edit((int)$m[1]);
elseif ($path === '/owner/settings') Owner::settings();
elseif ($path === '/owner/users') Owner::users();
elseif ($path === '/owner/categories') Owner::taxonomy();
elseif (preg_match('~^/media/(\d+)/(480|1200)$~', $path, $m)) Images::serve((int)$m[1], (int)$m[2]);
elseif ($path === '/sitemap.xml') Cookbook::sitemap();
elseif ($path === '/robots.txt') {
    header('Content-Type: text/plain');
    echo "User-agent: *\nDisallow: " . base_path() . "/owner\nDisallow: " . base_path() . "/login\nSitemap: " . url('sitemap.xml');
} else abort();
