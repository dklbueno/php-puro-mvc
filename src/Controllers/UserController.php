<?php 

namespace App\Controllers;

use App\Services\UserService;

class UserController
{
    private $service;
    
    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        header('Content-Type: application/json');
        echo json_encode($this->service->list());
    }

    public function store()
    {
        $input = json_decode(file_get_contents("php://input"), true);

        try {
            $this->service->create($input);

            http_response_code(201);
            echo json_encode(['status' => 'created']);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}