<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Modelo.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';
require_once __DIR__ . '/Http.php';
require_once __DIR__ . '/View.php';
require_once __DIR__ . '/../controllers/FormInput.php';
require_once __DIR__ . '/../controllers/CrudController.php';

if (!defined('BOOKMANAGER_VERCEL')) {
    session_start([
        'use_strict_mode' => true,
        'cookie_httponly' => true,
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Lax',
    ]);
}

set_exception_handler(static function (Throwable $exception): void {
    error_log((string) $exception);
    Http::error(500, 'Servicio temporalmente no disponible', 'Revisa la conexión a la base de datos e inténtalo de nuevo.');
});
