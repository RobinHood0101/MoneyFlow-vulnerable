<?php

use Core\App;
use Core\Database;
 $db = App::resolve(Database::class);
?>
<section class="mt-10">
    <h2 class="text-3xl mb-2">Add new transaction</h2>
    <form method="post" action="/transaction" class="flex flex-col gap-2">
        <?= csrf_field() ?>

        <div class="flex gap-2">
            <label for="expensesRadio">Expense</label>
            <input class="radio" type="radio" id="expensesRadio" name="isExpense" value="1" required><br>
            <label for="incomeRadio">Income</label>
            <input class="radio" type="radio" id="incomeRadio" name="isExpense" value="0" required><br>
        </div>
        <label for="valueInput">Amount</label>
        <input class="input w-full" type="text" name="value" id="valueInput" required><br>
        <label for="descriptionInput">Description</label>
        <input class="input w-full" type="text" name="description" id="descriptionInput" required><br>
        <label class="mr-10" for="accountSelect">Select account</label>
        <select class="select w-full" name="accountId" id="accountSelect" required>
            <?php
            foreach ($accounts as $account) {
                echo '<option value="' . $account['account_id'] . '">' . $account['name'] . '</option>';
            }
            ?>
        </select>
        <label class="mr-10" for="categorySelect">Category</label>
        <select class="select w-full" name="categoryId" id="categorySelect" required>
            <?php
            $sql = "SELECT * FROM categories WHERE user_id = ?";
            $categories = $db->executeQuery($sql, [$_SESSION['user_id']]);
            while ($row = $categories->fetch_assoc()) {
                echo '<option value="' . $row['category_id'] . '">' . $row['name'] . '</option>';
            }
            ?>
        </select><br>
        <input class="btn btn-primary" type="submit" name="addTransaction" value="Add">
    </form>
</section>
<section class="mt-10">
    <h2 class="text-3xl mb-2">My accounts</h2>
    <div class="w-full overflow-hidden rounded-lg border border-slate-200">
        <table class="w-full">
            <thead class="border-b border-slate-200 bg-slate-100 text-sm font-medium text-slate-600 dark:bg-slate-900">
            <tr>
                <th class="px-2.5 py-2 text-start font-medium">Name</th>
                <th class="px-2.5 py-2 text-start font-medium">Balance</th>
                <th class="px-2.5 py-2 text-start font-medium">Options</th>
            </tr>
            </thead>
            <tbody class="group text-sm">
            <?php
            if ($accounts) {
                foreach ($accounts as $account) {
                    echo '<tr class="border-b border-slate-200 last:border-0">';
                    echo '<td class="p-3">' . $account['name'] . '</td>';
                    echo '<td class="p-3">' . $account['balance'] . ' Fr.' . '</td>';
                    echo '<td class="p-3">
                        <form action="/account/delete?id=' . $account['account_id'] . '" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input class="cursor-pointer text-red-500" type="submit" value="Delete">
                        </form>

                        <a class="cursor-pointer text-blue-500" href="/account/edit?id=' . $account['account_id'] . '">Edit</a></td>';
                    echo '</tr>';
                }
            } else {
                echo "<tr><td colspan='3' class='p-3'>No accounts found, please create an accounts to start</td></tr>";
            }

            ?>
            </tbody>
        </table>
    </div>

    <form class="mt-3" method="POST" action="/account">
        <?= csrf_field() ?>

        <input class="input" type="text" name="name" id="nameInput" placeholder="Name" required>
        <input class="input" type="text" name="balance" id="balanceInput" placeholder="Balance" required>
        <input class="btn btn-primary" type="submit" name="addAccount" value="Create new account">
    </form>
</section>
<section class="mt-10">
    <h2 class="text-3xl mb-2">Recent transactions</h2>
    <div class="w-full overflow-hidden rounded-lg border border-slate-200">
        <table class="w-full">
            <thead class="border-b border-slate-200 bg-slate-100 text-sm font-medium text-slate-600 dark:bg-slate-900">
            <tr>
                <th class="px-2.5 py-2 text-start font-medium">Value</th>
                <th class="px-2.5 py-2 text-start font-medium">Description</th>
                <th class="px-2.5 py-2 text-start font-medium">Account</th>
                <th class="px-2.5 py-2 text-start font-medium">Category</th>
                <th class="px-2.5 py-2 text-start font-medium">Date</th>
                <th class="px-2.5 py-2 text-start font-medium">Options</th>
            </tr>
            </thead>
            <tbody class="group text-sm">
            <?php
            $transactionsArray = $transaction->getAll();
            if ($transactionsArray) {
                foreach ($transactionsArray as $row) {
                    $transactionId = $row['transaction_id'];
                    echo '<tr class="border-b border-slate-200 last:border-0">';
                    echo '<td class="p-3 ' . ($row['isExpense'] == 1 ? 'text-red-400' : 'text-green-400') . '">' . $row['value'] . ' Fr.' . '</td>';
                    echo '<td class="p-3">' . $row['description'] . '</td>';
                    echo '<td class="p-3">' . $row['name'] . '</td>';
                    echo '<td class="p-3">' . $row['category'] . '</td>';
                    echo '<td class="p-3">' . $row['date'] . '</td>';
                    echo '<td class="p-3">
                        <form action="/transaction/delete?id=' . $transactionId . '" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input class="cursor-pointer text-red-500" type="submit" value="Delete">
                        </form>

                        <a class="cursor-pointer text-blue-500" href="/transaction/edit?id=' . $transactionId . '">Edit</a></td>';
                    echo '</tr>';
                }
            } else {
                echo "<tr><td colspan='6' class='p-3'>No transactions found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</section>

<canvas id="myChart" class="mt-10"></canvas>

<script src="/js/lineChart.js"></script>
