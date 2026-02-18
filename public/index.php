<?php

use Core\Database;
use Core\Router;
use Core\App;
use Core\Session;

require_once __DIR__ . '/../Core/functions.php';

// start session
require_once base_path('session.php');

require base_path('/vendor/autoload.php');

require base_path('Core/bootstrap.php');

$config = require base_path('config.php');

if ($config['env'] !== 'development') {
//    error_reporting(0);
}

header("Content-Security-Policy: 
    default-src 'self'; 
    script-src self; 
    style-src 'self'; 
    img-src 'self';
");

$db = App::resolve(Database::class);

$router = new Router();
require base_path('routes.php');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

$router->route($uri, $method);

Session::unflash();
