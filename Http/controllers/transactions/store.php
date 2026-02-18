<?php

// CSRF-Token validation
use App\Transaction;

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo "CSRF token validation failed";
    exit;
}

$transaction = new Transaction();

if (isset($_POST['addTransaction'])) {
    $isExpense = $_POST['isExpense'] === '1' ? 1 : 0;
    $value = (float) $_POST['value'];
    $description = $_POST['description'];
    $accountId = (int) $_POST['accountId'];
    $categoryId = (int) $_POST['categoryId'];
    if ($value && $description && $accountId && $categoryId) {
        $message = $transaction->create($isExpense, $value, $description, $accountId, $categoryId);
    } else {
        $message = "Please fill in all fields";
        echo $message;
    }
    redirect('/dashboard');
}
