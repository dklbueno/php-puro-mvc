<?php

namespace App\Database;

use PDO;

class Connection
{
    public function connect(): PDO
    {
        static $instance = null;
        if ($instance === null) {
            $instance = new PDO(
                getenv('DB_CONNECTION_STRING'),
                getenv('DB_USER'),
                getenv('DB_PASSWORD'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        }
        return $instance;
    }
}