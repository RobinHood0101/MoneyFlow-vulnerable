<?php

use Core\App;
use Core\Container;
use Core\Database;

//spl_autoload_register(static function ($class) {
//    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
//
//    $path = base_path($class . '.php');
//
//    if (file_exists($path)) {
//        require $path;
//    }
//});

$container = new Container();

$container->bind(Database::class, function () {
    $config = require base_path('config.php');
    return new Database($config['db']);
});

App::setContainer($container);
