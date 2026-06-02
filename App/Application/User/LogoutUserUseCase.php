<?php
namespace App\Application\User;

class LogoutUserUseCase
{
    public function execute(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);
        session_destroy();
    }
}