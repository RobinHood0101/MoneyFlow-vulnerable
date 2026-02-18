<?php

namespace App;

use Core\App;
use Core\Database;

class Transaction extends Model
{
    public function create(
        bool $isExpense,
        float $value,
        string $description,
        int $accountId,
        int $categoryId
    ): bool {
        $sql = "INSERT INTO transactions (isExpense, value, description ,account_id, category_id) VALUES (?, ?, ?, ?, ?)";
        $resInsert = $this->db->executeQuery($sql, [$isExpense ? 1 : 0, $value, $description, $accountId, $categoryId]);

        $sql = "UPDATE accounts SET balance = balance " . ($isExpense ? "-" : "+") . " ? WHERE account_id = ?";
        $resUpdate = $this->db->executeQuery($sql, [$value, $accountId]);

        return $resInsert && $resUpdate && $this->db->affected_rows > 0;
    }

    public function getAll(): ?array
    {
        $sql = "
            SELECT ac.user_id, tr.transaction_id, tr.isExpense ,tr.value, tr.description ,tr.date, ac.name, ca.name as category
            FROM accounts ac 
            INNER JOIN transactions tr 
            ON tr.account_id = ac.account_id
            INNER JOIN categories ca ON tr.category_id = ca.category_id
            WHERE ac.user_id = ?
            ORDER BY tr.date DESC
            LIMIT 10
        ";
        $res = $this->db->executeQuery($sql, [$this->user_id]);
        return $res->fetch_All(MYSQLI_ASSOC) ?: null;
    }

    public function getById(int $transactionId): ?array
    {
        $sql = "SELECT * FROM transactions WHERE transaction_id = ?";
        $res = $this->db->executeQuery($sql, [$transactionId]);
        return $res->fetch_assoc() ?: null;
    }

    public function update(
        int $transactionId,
        bool $isExpense,
        float $value,
        string $description,
        int $accountId,
        int $categoryId
    ): bool {
        $transactionBeforeUpdate = $this->getById($transactionId);
        $valueBeforeUpdate = $transactionBeforeUpdate['value'];
        $isExpenseBeforeUpdate = $transactionBeforeUpdate['isExpense'];
        $accountIdBeforeUpdate = $transactionBeforeUpdate['account_id'];

        $sql = "UPDATE transactions SET isExpense = ? , value = ?, description = ?, account_id = ?, category_id = ? 
                WHERE transaction_id = ?";
        $resTransactionUpdate = $this->db->executeQuery(
            $sql,
            [$isExpense, $value, $description, $accountId, $categoryId, $transactionId]
        );


        // change isExpense option
        if ($isExpenseBeforeUpdate != $isExpense) {
            $this->updateAccountBalanceForExpenseChange(
                $accountId,
                $isExpenseBeforeUpdate,
                $isExpense,
                $valueBeforeUpdate,
                $value
            );
        } else {
            // Update accounts balance
            $valueDifference = abs($value - $valueBeforeUpdate);
            $this->updateAccountBalance($accountId, $isExpense, $valueDifference);
        }

        // Check if accounts changed
        if ($accountIdBeforeUpdate != $accountId) {
            $this->updateAccountBalance($accountId, $isExpense, $value);
            $this->updateAccountBalance($accountIdBeforeUpdate, !$isExpense, $value);
        }

        return $resTransactionUpdate && $this->db->affected_rows > 0;
    }

    private function updateAccountBalanceForExpenseChange(
        int $accountId,
        bool $isExpenseBeforeUpdate,
        bool $isExpense,
        float $valueBeforeUpdate,
        float $value
    ): void {
        $valueToChange = $valueBeforeUpdate + $value;
        if ($isExpense == 1) {
            $sql = "UPDATE accounts SET balance = balance - ? WHERE account_id = ?";
            $this->db->executeQuery($sql, [$valueToChange, $accountId]);
        } else {
            $sql = "UPDATE accounts SET balance = balance + ? WHERE account_id = ?";
            $this->db->executeQuery($sql, [$valueToChange, $accountId]);
        }
    }

    private function updateAccountBalance(int $accountId, bool $isExpense, float $valueDifference): void
    {
        if ($isExpense == 1) {
            $sql = "UPDATE accounts SET balance = balance - ? WHERE account_id = ?";
        } else {
            $sql = "UPDATE accounts SET balance = balance + ? WHERE account_id = ?";
        }
        $this->db->executeQuery($sql, [$valueDifference, $accountId]);
    }

    public function delete(int $transactionId): bool
    {
        // check if is right user
        $sql = "SELECT tr.account_id, tr.isExpense, tr.value FROM transactions tr
                JOIN accounts ON tr.account_id = accounts.account_id 
                WHERE transaction_id = ? AND accounts.user_id = ?";

        $res = $this->db->executeQuery($sql, [$transactionId, $this->user_id]);
        $transaction = $res->fetch_assoc();

        if (!$transaction) {
            return false;
        }

        // delete Transaction
        $sql = "DELETE FROM transactions WHERE transaction_id = ?";
        $resDelete = $this->db->executeQuery($sql, [$transactionId]);

        // update balance in accounts
        if ($resDelete) {
            if ($transaction['isExpense'] == 1) {
                $sql = "UPDATE accounts SET balance = balance + ? WHERE account_id = ?";
            } else {
                $sql = "UPDATE accounts SET balance = balance - ? WHERE account_id = ?";
            }
            $this->db->executeQuery($sql, [$transaction['value'], $transaction['account_id']]);
            return true;
        }

        return false;
    }

    public function __toString(): string
    {
        return "Transaction Object";
    }
}
