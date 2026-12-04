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

        if (defined('BOOKMANAGER_VERCEL')) {
            $this->settings = [
                'host' => (string) getenv('BOOKMANAGER_DB_HOST'),
                'port' => (int) (getenv('BOOKMANAGER_DB_PORT') ?: 3306),
                'name' => (string) getenv('BOOKMANAGER_DB_NAME'),
                'user' => (string) getenv('BOOKMANAGER_DB_USER'),
                'password' => (string) getenv('BOOKMANAGER_DB_PASSWORD'),
            ];
        }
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

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                (PHP_VERSION_ID >= 80400 ? Pdo\Mysql::ATTR_FOUND_ROWS : PDO::MYSQL_ATTR_FOUND_ROWS) => true,
            ];

            if (defined('BOOKMANAGER_VERCEL')) {
                $caFile = openssl_get_cert_locations()['default_cert_file'];
                $sslCa = PHP_VERSION_ID >= 80400 ? Pdo\Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA;
                $verifyCert = PHP_VERSION_ID >= 80400
                    ? Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT
                    : PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;
                $options[$sslCa] = is_readable($caFile)
                    ? $caFile
                    : '/etc/pki/tls/certs/ca-bundle.crt';
                $options[$verifyCert] = true;
            }

            $this->connection = new PDO($dsn, $this->settings['user'], $this->settings['password'], $options);
        }

        return $this->connection;
    }
}
