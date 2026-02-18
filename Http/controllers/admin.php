<?php

use Core\App;
use Core\Database;

// auth check
if (!isset($_SESSION['user_id'])) {
    header('Location: login');
    exit;
}

if (!is_admin()) {
    abort(403);
}

function listUsers(): void
{
    $db = App::resolve(Database::class);
    $sql = "SELECT * FROM users";
    $res = $db->executeQuery($sql);

    if (!$res) {
        exit("Error executing query");
    }

    foreach ($res as $user) {
        echo "User: " . htmlspecialchars($user['username']) . "<br>";
        echo "Email: " . htmlspecialchars($user['email']) . "<br>";
        echo "Admin: " . (htmlspecialchars($user['admin']) ? "true" : "false") . "<br>";
        echo "<hr>";
    }
}

view('admin', [
    'title' => 'Admin',
    'header' => 'Admin',
]);
