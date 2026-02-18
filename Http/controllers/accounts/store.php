<?php

// CSRF-Token validation
use App\Account;

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo "CSRF token validation failed";
    exit;
}

$account = new Account();

if (isset($_POST['addAccount'])) {
    $name = $_POST['name'];
    $balance = $_POST['balance'];
    if (!empty($name) && !empty($balance)) {
        $account->create($name, $balance);
        redirect('/dashboard');
    } else {
        echo "Please fill in all fields";
    }
}
