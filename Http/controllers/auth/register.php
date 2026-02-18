<?php

use Core\App;
use Core\Database;
use Core\Validator;

if (isset($_SESSION['user_id'])) {
    redirect('/dashboard');
}

$db = App::resolve(Database::class);
$status = "Please register to access the site.";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check CSRF Token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token verification failed.");
    }

    if (!empty($_POST['username']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['password-confirm'])) {
        $username = htmlentities(trim($_POST['username']));
        $email = htmlentities(trim($_POST['email']));
        $password = trim($_POST['password']);
        $password_confirm = trim($_POST['password-confirm']);

        if (!Validator::email($email)) {
            $status = "Invalid email address.";
        }

        if ($password !== $password_confirm) {
            $status = "Passwords do not match.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $check_username_sql = "SELECT user_id FROM users WHERE username = ?";
            $check_username_result = $db->executeQuery($check_username_sql, [$username]);

            if ($check_username_result && $check_username_result->num_rows > 0) {
                $status = "Username already exists. Please choose another one.";
            } else {
                $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                if ($db->executeQuery($insert_sql, [$username, $email, $hashed_password])) {
                    $status = "Registration successful. You can now login.";
                    // Delete CSRF Token
                    unset($_SESSION['csrf_token']);
                } else {
                    $status = "Error during registration.";
                }
            }
        }
    } else {
        $status = "Please fill in all the fields.";
    }
}

view('register', [
    'status' => $status,
    'title' => 'Register'
]);
