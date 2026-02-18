<form method="POST" action="update">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PATCH">
    <label class="label" for="expensesRadio">Expense</label>
    <input class="radio" type="radio" id="expensesRadio" name="isExpense" value="1" <?php
    use App\Category;

    echo ($transaction['isExpense'] == 1 ? 'checked' : ''); ?>><br>

    <label class="label" for="incomeRadio">Income</label>
    <input class="radio" type="radio" id="incomeRadio" name="isExpense" value="0" <?= ($transaction['isExpense'] == 0 ? 'checked' : ''); ?>><br>

    <label class="label" for="valueInput">Value</label><br>
    <input class="input" type="text" name="value" value="<?=  $transaction['value'] ?>" id="valueInput" required><br>

    <label class="label" for="discriptionInput">Description</label><br>
    <input class="input" type="text" name="description" value="<?=  $transaction['description'] ?>" id="descriptionInput" required><br>
    <!-- Account and Category select -->

    <label class="label" for="accountSelect">Select account</label><br>
    <select class="select" name="accountId" id="accountSelect" required>
        <?php
        $accounts = $account->getAll();
        foreach ($accounts as $account) {
            echo '<option value="' . $account['account_id'] . '"' . ($transaction['account_id'] == $account['account_id'] ? 'selected' : '') . '>' . $account['name'] . '</option>';
        }
        ?>
    </select><br>
    <label class="label" for="categorySelect">Category</label><br>
    <select class="select" name="categoryId" id="categorySelect" required>
        <?php
        $category = new Category();
        $categories = $category->getAll();
        foreach ($categories as $category) {
            echo '<option value="' . $category['category_id'] . '"' . ($transaction['category_id'] == $category['category_id'] ? 'selected' : '') .'>' . $category['name'] . '</option>';
        }
        ?>
    </select><br>

    <input class="btn btn-primary mt-4" type="submit" value="Save">
    <input class="btn btn-warning mt-4" type="reset" value="Reset">
</form>
<a class="btn btn-error mt-4" href="/dashboard">Cancel</a>
