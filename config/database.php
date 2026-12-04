<?php

declare(strict_types=1);

final class Database
{
    private array $settings;
    private ?PDO $connection = null;

    public function __construct()
    {
        $local = __DIR__ . '/database.local.php';
        $this->settings = is_file($local) ? require $local : require __DIR__ . '/database.example.php';
    }

    public function connect(): PDO
    {
        if ($this->connection === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $this->settings['host'],
                $this->settings['port'],
                $this->settings['name']
            );

            $this->connection = new PDO($dsn, $this->settings['user'], $this->settings['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_FOUND_ROWS => true,
            ]);
        }

        return $this->connection;
    }
}
