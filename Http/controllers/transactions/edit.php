<?php

use App\Account;
use App\Transaction;

$transaction_id = $_GET['id'];
if (!isset($transaction_id)) {
    redirect('/dashboard');
}

$transaction = new Transaction();
$transactionContent = $transaction->getById($transaction_id);

view('transactions/edit', [
    'title' => 'Edit Transaction',
    'header' => 'Edit Transaction',
    'transaction' => $transactionContent,
    'account' => new Account()
]);
