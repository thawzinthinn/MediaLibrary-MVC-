<?php

namespace App\Controller\Api;

use App\Application\User\GetAllUsersUseCase;
use App\Application\User\GetUserUseCase;

class ApiUserController
{
    private GetAllUsersUseCase $getAllUsersUseCase;
    private GetUserUseCase $getUserUseCase;

    public function __construct(
        GetAllUsersUseCase $getAllUsersUseCase,
        GetUserUseCase $getUserUseCase
    ) {
        $this->getAllUsersUseCase = $getAllUsersUseCase;
        $this->getUserUseCase = $getUserUseCase;
    }

    public function index(): void
    {
        header('Content-Type: application/json');

        try {
            $users = $this->getAllUsersUseCase->execute();

            echo json_encode([
                'success' => true,
                'data' => $users
            ]);
        } catch (\Throwable $e) {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function show(): void
    {
        header('Content-Type: application/json');

        try {
            $id = (int) ($_GET['id'] ?? 0);

            if ($id <= 0) {
                throw new \Exception("Invalid user id");
            }

            $user = $this->getUserUseCase->execute($id);

            if (!$user) {
                throw new \Exception("User not found");
            }

            echo json_encode([
                'success' => true,
                'data' => $user
            ]);

        } catch (\Throwable $e) {
            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}