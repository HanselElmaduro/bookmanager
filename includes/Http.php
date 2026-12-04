<?php

declare(strict_types=1);

final class Http
{
    public static function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    public static function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function verifyCsrf(): void
    {
        $token = $_POST['_csrf'] ?? '';

        if (!is_string($token) || !hash_equals(self::csrfToken(), $token)) {
            self::error(403, 'Formulario no válido', 'Abre la página de nuevo y vuelve a enviar el formulario.');
        }
    }

    public static function redirect(string $location): void
    {
        header('Location: ' . $location, true, 303);
        exit;
    }

    public static function error(int $status, string $pageTitle, string $message): void
    {
        http_response_code($status);
        View::render('error', compact('pageTitle', 'message'));
        exit;
    }
}
