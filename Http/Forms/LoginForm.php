<?php

namespace Http\Forms;

use Core\Validator;

class LoginForm
{
    protected array $errors = [];

    public function validate($username, $password)
    {
        if (!Validator::string($username, 5, 20)) {
            $this->errors['username'] = "Username must be between 5 and 20 characters.";
        }

        if (!Validator::string($password, 8, 255)) {
            $this->errors['password'] = "Password must be between 8 and 40 characters.";
        }

        return $this->errors;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
