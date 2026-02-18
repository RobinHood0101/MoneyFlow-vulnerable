<?php

use App\Account;

$account_id = $_GET['id'];
if (!isset($account_id)) {
    redirect('/dashboard');
}

$account = new Account();
$accountContent = $account->getById($account_id);

view('accounts/edit', [
    'title' => 'Edit Account',
    'header' => 'Edit Account',
    'account' => $accountContent
]);
