<?php
require dirname(__DIR__) . '/app/bootstrap.php';

use Timpla\Controllers\{PublicController as Cookbook, OwnerController as Owner};
use Timpla\Services\{Auth, Images};

$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$base = base_path();
if ($base !== '' && str_starts_with($path, $base . '/')) $path = substr($path, strlen($base));
$path = '/' . trim($path, '/');
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST') {
    if ($path === '/logout') {
        Auth::requireOwner();
        require_csrf();
        Auth::logout();
        redirect('');
    } elseif ($path === '/guest') {
        require_csrf();
        $_SESSION['guest'] = true;
        redirect('recipes');
    } else abort(405, 'Method not allowed.');
    exit;
}
if ($path === '/') Cookbook::home();
elseif ($path === '/recipes') Cookbook::gallery();
elseif ($path === '/owner/settings') Owner::settings();
elseif ($path === '/owner/categories') Owner::taxonomy();
elseif (preg_match('~^/media/(\d+)/(480|1200)$~', $path, $m)) Images::serve((int)$m[1], (int)$m[2]);
elseif ($path === '/sitemap.xml') Cookbook::sitemap();
else abort();
