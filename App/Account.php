<?php

namespace App;

use Core\App;
use Core\Database;

class Account extends Model
{
    public function create(string $name, float $balance): bool
    {
        $sql = "INSERT INTO accounts (name, balance, user_id) VALUES (?, ?, ?)";
        $res = $this->db->executeQuery($sql, [$name, $balance, $this->user_id]);
        return $res && $this->db->affected_rows > 0;
    }

    public function getAll(): ?array
    {
        $sql = "SELECT * FROM accounts WHERE user_id = ?";
        $res = $this->db->executeQuery($sql, [$this->user_id]);
        return $res->fetch_all(MYSQLI_ASSOC) ?: null;
    }

    public function getById(int $accountId): ?array
    {
        $sql = "SELECT * FROM accounts WHERE account_id = ?";
        $res = $this->db->executeQuery($sql, [$accountId]);
        return $res->fetch_assoc() ?: null;
    }

    public function update(int $accountId, string $name, float $balance): ?bool
    {
        $sql = "UPDATE accounts SET name = ? , balance = ? WHERE account_id = ?";
        return $this->db->executeQuery($sql, [$name, $balance, $accountId]);
    }

    public function delete(int $accountId): bool
    {
        $userId = $_SESSION['user_id'];

        // delete all transactions associated with the accounts
        $sql = "DELETE FROM transactions WHERE account_id = ?";
        $this->db->executeQuery($sql, [$accountId]);

        // delete accounts
        $sql = "DELETE FROM accounts WHERE account_id = ? AND user_id = ?";
        $res = $this->db->executeQuery($sql, [$accountId, $userId]);

        return $res && $this->db->affected_rows > 0;
    }
}
