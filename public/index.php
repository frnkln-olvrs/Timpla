<?php
require dirname(__DIR__) . '/app/bootstrap.php';

use Timpla\Controllers\{PublicController as Cookbook, OwnerController as Owner};
use Timpla\Services\{Auth, Images};

$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$base = base_path();
if ($base !== '' && str_starts_with($path, $base . '/')) $path = substr($path, strlen($base));
