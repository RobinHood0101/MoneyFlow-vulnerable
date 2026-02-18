<?php

namespace Core;

use mysqli;
use mysqli_result;
use mysqli_sql_exception;

class Database
{
    private mysqli $connection;

    public function __construct($config)
    {
        try {
            $this->connection = @new mysqli(
                $config['host'] ?? 'localhost',
                $config['user'] ?? 'root',
                $config['password'] ?? '',
                $config['database'] ?? 'moneyflow',
            );
        } catch (mysqli_sql_exception $e) {
            error_log("Database connection failed: " . $e->getMessage());
            exit("Database connection failed: " . $e->getMessage());
        }
    }

    public function executeQuery(string $sql, array $params = []): ?mysqli_result
    {
        try {
            $result = $this->connection->execute_query($sql, $params);
            if ($result === false) {
                error_log("DB Query failed: " . $this->connection->error . " | SQL: $sql");
            }
            return $result === true ? null : $result;
        } catch (mysqli_sql_exception $e) {
            error_log("DB Query failed: " . $e->getMessage() . " | SQL: $sql");
            if (ini_get('display_errors')) {
                echo "DB Query failed: " . $e->getMessage();
            }
            return null;
        }
    }

    // close connection
    public function __destruct()
    {
        $this->connection->close();
    }
}
