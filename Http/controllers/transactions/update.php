<?php

use App\Account;
use App\Transaction;
use Core\App;
use Core\Database;


$db = App::resolve(Database::class);

if (!isset($_GET['transaction_id']) || !is_numeric($_GET['transaction_id'])) {
    redirect('/dashboard');
}

$transaction_id = (int) $_GET['transaction_id'];


// User verification
$sql = "SELECT account_id, name, balance, user_id FROM accounts WHERE user_id = ? 
        AND account_id = (SELECT account_id FROM transactions WHERE transaction_id = ?)";
$res = $db->executeQuery($sql, [$_SESSION['user_id'], $transaction_id]);

if ($res->num_rows === 0) {
    redirect('/dashboard');
}

$transaction = new Transaction();
$transaction = $transaction->getById($transaction_id);

$account = new Account();

// if form sent
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isExpense = (int) $_POST['isExpense'];
    $value = (float) trim($_POST['value']);
    $description = trim($_POST['description']);
    $account_id = (int) $_POST['accountId'];
    $category_id = (int) $_POST['categoryId'];


    if (!empty($value) && !empty($description)) {
        $transaction->update($transaction_id, $isExpense, $value, $description, $account_id, $category_id);
        redirect('/dashboard');
    } else {
        echo "please enter text";
    }
}
