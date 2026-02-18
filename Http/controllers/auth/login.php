<?php

use Core\Authenticator;
use Core\Session;
use Http\Forms\LoginForm;

if (isset($_SESSION['user_id'])) {
    redirect('/dashboard');
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check CSRF Token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token verification failed.");
    }

    $username = htmlentities(trim($_POST['username']));
    $password = trim($_POST['password']);

    $auth = new Authenticator();
    $form = new LoginForm();

    $form->validate($username, $password);

    if (empty($form->errors()) && $auth->attempt($username, $password)) {
        redirect('/dashboard');
    }

    $errors = array_merge($form->errors(), $auth->errors());
}

Session::flash('errors', $errors);


//return redirect('/login');

view('login', [
    'errors' => $errors,
    'title' => 'Login'
]);
