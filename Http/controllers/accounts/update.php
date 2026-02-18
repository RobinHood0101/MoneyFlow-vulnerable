<?php

use App\Account;
use Core\App;
use Core\Database;

$db = App::resolve(Database::class);
// Verfify User
$account_id = htmlentities($_POST['id']);

$sql = "SELECT  account_id, name, balance, user_id from accounts WHERE user_id = ? AND account_id = ?";
$res = $db->executeQuery($sql, [$_SESSION['user_id'], $account_id]);

if (!($res->num_rows > 0)) {
    redirect('/dashboard');
}
$account = new Account();
$accountContent = $account->getById($account_id);


// Save
if (isset($_POST['editAccount']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlentities($_POST['name']) ?? 'undefined';
    $balance = htmlentities($_POST['balance']) ?? 0;
    if ($account->update($account_id, $name, $balance)) {
        redirect('/dashboard');
    }

    echo "Error saving";
}

view('accounts/edit', []);
