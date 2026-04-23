<?php

namespace App\Repositories;

use PDO;

class UserRepository
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all()
    {
        return $this->db->query("SELECT * FROM users")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name, $email)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email) VALUES (:name, :email)"
        );

        $stmt->execute([
            'name' => $name,
            'email' => $email
        ]);
    }
}