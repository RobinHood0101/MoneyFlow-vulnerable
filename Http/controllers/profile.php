<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

if (!isset($_SESSION['user_id'])) {
    redirect('login');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token verification failed.");
    }
    $name = trim(htmlentities($_POST['name'])) ?? 'undefined';
    $sql = "INSERT INTO categories (name, user_id) VALUES (?, ?)";
    $db->executeQuery($sql, [$name, $_SESSION['user_id']]);

    redirect('/profile');
}

view('profile', [
    'title' => 'Profile',
    'header' => 'Profile'
]);
