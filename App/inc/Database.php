<?php

namespace App\inc;

use PDO;
//System Path(for php)
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// browser path (for css, js, images)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/MediaLibrary-MVC-DDD');
}
class Database
{
    private static ?PDO $connection = null;
    private static string $host = '127.0.0.1';
    private static string $dbname = 'Database01';
    private static string $user = 'root';
    private static string $pass = '';

    private static function getConfig(): array
    {
        return [
            'host' => $_ENV['DB_HOST'] ?? self::$host,
            'dbname' => $_ENV['DB_DATABASE'] ?? self::$dbname,
            'user' => $_ENV['DB_USERNAME'] ?? self::$user,
            'pass' => $_ENV['DB_PASSWORD'] ?? self::$pass,
        ];
    }

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $config = self::getConfig();

            self::$connection = new PDO(
                "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8",
                $config['user'],
                $config['pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            self::ensureUsersTableExists(self::$connection);
        }

        return self::$connection;
    }

    private static function ensureUsersTableExists(PDO $pdo): void
    {
        $result = $pdo->query("SHOW TABLES LIKE 'users'")->fetchColumn();

        if ($result === false) {
            $pdo->exec(
                "CREATE TABLE `users` (
                    `id` INT NOT NULL AUTO_INCREMENT,
                    `name` VARCHAR(100) NOT NULL,
                    `email` VARCHAR(255) NOT NULL,
                    `password` VARCHAR(255) NOT NULL,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_email` (`email`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;"
            );
        }
    }
}
