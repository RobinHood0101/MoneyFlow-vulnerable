<?php

use App\Account;

$accountId = $_GET['id'];
$account = new Account();
$account->delete($accountId);
redirect('/dashboard');
