<form method="POST" action="update">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="id" value="<?= $account['account_id'] ?>">
    <label class="label" for="nameInput">Name</label><br>
    <input class="input" type="text" name="name" value="<?= $account['name'] ?>" id="nameInput" required><br>
    <label class="label" for="balanceInput">Balance</label><br>
    <input class="input" type="text" name="balance" value="<?= $account['balance'] ?>" id="balanceInput" required><br>
    <input class="btn btn-primary mt-4" type="submit" name="editAccount" value="Save">
    <input class="btn btn-warning mt-4" type="reset" value="Reset">
</form>
<a class="btn btn-error mt-4" href="/dashboard">Cancel</a>
