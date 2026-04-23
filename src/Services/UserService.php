<?php

namespace App\Services;

use App\Repositories\UserRepository;

class UserService
{
    private $repo;

    public function __construct(UserRepository $repo)
    {
        $this->repo = $repo;
    }

    public function list()
    {
        return $this->repo->all();
    }

    public function create($data)
    {
        if (empty($data['name']) || empty($data['email'])) {
            throw new \Exception("Dados inválidos");
        }

        return $this->repo->create($data['name'], $data['email']);
    }
}