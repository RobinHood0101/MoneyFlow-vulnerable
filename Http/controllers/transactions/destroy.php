<?php

use App\Transaction;

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Transaction-ID!");
}
$transactionId = (int) htmlentities($_GET['id']);

$transaction = new Transaction();
$transaction->delete($transactionId);

redirect('/dashboard');
