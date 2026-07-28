<?php

namespace App\Core;

use App\Config\Database;
use PDO;

abstract class Model
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }
}