<?php

declare(strict_types=1);

final class Http
{
    private const CSRF_COOKIE = '__Host-bookmanager-csrf';

    public static function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    public static function csrfToken(): string
    {
        if (defined('BOOKMANAGER_VERCEL')) {
            $token = $_COOKIE[self::CSRF_COOKIE] ?? '';
            if (is_string($token) && preg_match('/\A[a-f0-9]{64}\z/', $token)) {
                return $token;
            }

            $token = bin2hex(random_bytes(32));
            self::setCookie(self::CSRF_COOKIE, $token);
            return $_COOKIE[self::CSRF_COOKIE] = $token;
        }

        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function verifyCsrf(): void
    {
        $token = $_POST['_csrf'] ?? '';

        $expected = defined('BOOKMANAGER_VERCEL') ? ($_COOKIE[self::CSRF_COOKIE] ?? '') : self::csrfToken();
        if (!is_string($token) || !is_string($expected)
            || !preg_match('/\A[a-f0-9]{64}\z/', $expected) || !hash_equals($expected, $token)) {
            self::error(403, 'Formulario no válido', 'Abre la página de nuevo y vuelve a enviar el formulario.');
        }
    }

    public static function setFlash(string $section, string $status): void
    {
        if (defined('BOOKMANAGER_VERCEL')) {
            self::setCookie('__Host-bookmanager-' . $section, $status, time() + 60);
        } else {
            $_SESSION['flash'][$section] = $status;
        }
    }

    public static function takeFlash(string $section): string
    {
        if (defined('BOOKMANAGER_VERCEL')) {
            $name = '__Host-bookmanager-' . $section;
            $status = $_COOKIE[$name] ?? '';
            if ($status !== '') {
                self::setCookie($name, '', time() - 3600);
            }
            return is_string($status) ? $status : '';
        }

        $status = $_SESSION['flash'][$section] ?? '';
        unset($_SESSION['flash'][$section]);
        return $status;
    }

    private static function setCookie(string $name, string $value, int $expires = 0): void
    {
        setcookie($name, $value, [
            'expires' => $expires,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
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
