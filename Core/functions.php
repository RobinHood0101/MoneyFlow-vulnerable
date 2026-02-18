<?php

// TODO: Check if in dev
use Core\Session;

function dd($value): void
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
    die();
}

function view($name, $data = [])
{
    extract($data);

    ob_start();
    require base_path("views/$name.view.php");
    $content = ob_get_clean();

    require base_path("views/layouts/app.php");
}


function base_path($path = ''): string
{
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . $path;
}

function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

function is_admin(): bool
{
    return isset($_SESSION['username']) && $_SESSION['username'] === "admin";
}

function abort($code = 404): void
{
    http_response_code($code);
    require_once base_path('views/404.php');
    die();
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(
            $_SESSION['csrf_token'],
            ENT_QUOTES,
            'UTF-8'
        ) . '">';
}

function old(string $key, $default = null)
{
    return Session::get('old')[$key] ?? $default;
}
