<?php

namespace App\Controller;

use App\Http\Requests\UserRequest;
use App\Http\Requests\LoginRequest;
use App\Application\User\LoginUserUseCase;
use App\Application\User\RegisterUserUseCase;
use App\Application\User\GetUserUseCase;
use App\Application\User\GetAllUsersUseCase;
use App\Application\User\LogoutUserUseCase;

class UserController extends BaseController
{
    private LoginUserUseCase $loginUserUseCase;
    private RegisterUserUseCase $registerUserUseCase;
    private GetUserUseCase $getUserUseCase;
    private GetAllUsersUseCase $getAllUsersUseCase;
    private LogoutUserUseCase $logoutUserUseCase;

    public function __construct(
        LoginUserUseCase $loginUserUseCase,
        RegisterUserUseCase $registerUserUseCase,
        GetUserUseCase $getUserUseCase,
        GetAllUsersUseCase $getAllUsersUseCase,
        LogoutUserUseCase $logoutUserUseCase
    ) {
        $this->loginUserUseCase = $loginUserUseCase;
        $this->registerUserUseCase = $registerUserUseCase;
        $this->getUserUseCase = $getUserUseCase;
        $this->getAllUsersUseCase = $getAllUsersUseCase;
        $this->logoutUserUseCase = $logoutUserUseCase;
    }
    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateRequest(LoginRequest::class);

                $this->loginUserUseCase->execute($data);

                $_SESSION['success'] = 'Login successful! Welcome back.';

                $this->redirect(BASE_URL . '/Public/index.php?page=home');
            } catch (\Throwable $e) {
                $errors = json_decode($e->getMessage(), true);

                if (!is_array($errors)) {
                    $errors = ['general' => $e->getMessage()];
                }

                $_SESSION['error'] = $errors;
                $_SESSION['old'] = $_POST;

                $this->redirect(BASE_URL . '/Public/index.php?page=login');
            }
        }

        $this->view('users/login', [
            'pageTitle' => 'Login',
            'section' => '',
            'hideSearch' => true,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateRequest(UserRequest::class);

                $this->registerUserUseCase->execute($data);

                $this->redirect(BASE_URL . '/Public/index.php?page=login');
            } catch (\Throwable $e) {
                $errors = json_decode($e->getMessage(), true);

                if (!is_array($errors)) {
                    $errors = ['general' => $e->getMessage()];
                }

                $_SESSION['error'] = $errors;
                $_SESSION['old'] = $_POST;

                $this->redirect(BASE_URL . '/Public/index.php?page=register');
            }
        }

        $this->view('users/register', [
            'pageTitle' => 'Register',
            'section' => '',
            'hideSearch' => true,
            'error' => $_SESSION['error'] ?? []
        ]);

        unset($_SESSION['error']);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout(): void
    {
        $this->logoutUserUseCase->execute();

        $this->redirect(BASE_URL . '/Public/index.php?page=login');
    }

    /*
    |--------------------------------------------------------------------------
    | USER LIST
    |--------------------------------------------------------------------------
    */
    public function index(): void
    {
        $users = $this->getAllUsersUseCase->execute();

        $this->view('users/index', [
            'pageTitle' => 'All Users',
            'section' => '',
            'users' => $users
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SINGLE USER
    |--------------------------------------------------------------------------
    */
    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $this->redirect(BASE_URL . '/Public/index.php?page=users');
        }

        $user = $this->getUserUseCase->execute($id);

        if (!$user) {
            $this->redirect(BASE_URL . '/Public/index.php?page=users');
        }

        $this->view('users/show', [
            'pageTitle' => $user['name'],
            'section' => '',
            'user' => $user
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE USER
    |--------------------------------------------------------------------------
    */
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'name' => $this->post('name'),
                'email' => $this->post('email'),
                'password' => $this->post('password')
            ];

            $this->registerUserUseCase->execute($data);

            $this->redirect(BASE_URL . '/Public/index.php?page=users');
        }

        $this->view('users/create', [
            'pageTitle' => 'Create User',
            'section' => ''
        ]);
    }
}