<?php

namespace Core;

use Core\Enums\LogType;

class Authenticator
{
    protected array $errors = [];

    public function attempt(string $username, string $password): bool
    {
        $db = App::resolve(Database::class);

        if (!empty($username) && !empty($password)) {
            $sql = "SELECT user_id, username, email, password FROM users WHERE username = ?";
            $result_user = $db->executeQuery($sql, [$username]);

            // Save login attempts
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $sql = "INSERT INTO login_attempts (ip_address) VALUES (?)";
            $db->executeQuery($sql, [$ip_address]);

            // Check login attempts
            $sql = "
            SELECT COUNT(*) AS attempt_count
            FROM login_attempts
            WHERE ip_address = ? AND attempt_time > DATE_SUB(NOW(), INTERVAL 15 MINUTE)
        ";
            $result = $db->executeQuery($sql, [$ip_address]);
            $row = $result ? $result->fetch_assoc() : ['attempt_count' => 0];

            if ($row['attempt_count'] >= 10) {
                $this->errors[] = "Too many login attempts. Please try again later. Please wait 15 minutes";
                return false;
            }

            // Check if username and password are correct
            if ($result_user && $result_user->num_rows === 1) {
                $user = $result_user->fetch_assoc();
                $hashed_password = $user['password'];

                if (password_verify($password, $hashed_password)) {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['username'] = $user['username'];

                    // Reset login attempts after successful login
                    $sql = "DELETE FROM login_attempts WHERE ip_address = ?";
                    $db->executeQuery($sql, [$ip_address]);

                    // log login
                    $logContent = "\n" . $_SESSION['username'] . " successfully logged in: " . date("Y-m-d H:i:s");

                    Logger::log($logContent, LogType::INFO);

                    // Delete CSRF Token
                    // unset($_SESSION['csrf_token']); // Keep token to avoid issues on next page if it checks it
                    return true;
                }

                $this->errors[] = "Invalid login credentials.";
            } else {
                $this->errors[] = "Invalid login credentials.";
            }
        } else {
            $this->errors[] = "Please provide both username and password.";
        }
        return false;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
