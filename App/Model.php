<?php

namespace App;

use Core\App;
use Core\Database;

class Model
{
    protected $db;
    protected $user_id;

    public function __construct()
    {
        $this->db = App::resolve(Database::class);
        $this->user_id = $_SESSION['user_id'];
    }
}
