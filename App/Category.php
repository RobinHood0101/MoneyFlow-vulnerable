<?php

namespace App;

use Core\App;
use Core\Database;

class Category extends Model
{
    public function create(string $name): bool
    {
        $sql = "INSERT INTO categories (name, user_id) VALUES (?, ?)";
        $res = $this->db->executeQuery($sql, [$name, $this->user_id]);
        return $res && $this->db->affected_rows > 0;
    }

    public function getAll(): ?array
    {
        $sql = "SELECT * FROM categories";
        $res = $this->db->executeQuery($sql);
        return $res->fetch_all(MYSQLI_ASSOC) ?: null;
    }

    public function getById(int $categoryId): ?array
    {
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        $res = $this->db->executeQuery($sql, [$categoryId]);
        return $res->fetch_assoc() ?: null;
    }

    public function update(int $categoryId, string $name, float $balance): bool
    {
        $sql = "UPDATE categories SET name = ? WHERE category_id = ?";
        $res = $this->db->executeQuery($sql, [$name, $categoryId]);

        return $res && $this->db->affected_rows > 0;
    }

    public function delete(int $accountId): bool
    {
        $userId = $_SESSION['user_id'];
        $sql = "DELETE FROM categories WHERE user_id = ?";
        $res = $this->db->executeQuery($sql, [$accountId, $userId]);

        return $res && $this->db->affected_rows > 0;
    }
}
