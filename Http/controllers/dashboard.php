<?php
use App\Account;
use App\Transaction;

$account = new Account();
$transaction = new Transaction();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login');
    exit;
}
$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// request accounts
$accounts = $account->getAll();

view('dashboard', [
    'username' => $username,
    'accounts' => $accounts,
    'transaction' => $transaction,
    'db' => $db,
    'title' => 'Dashboard',
    'header' => 'Dashboard'
]);
