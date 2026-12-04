<?php

declare(strict_types=1);

final class View
{
    public static function render(string $template, array $data = []): void
    {
        $pageTitle = 'Inicio';
        $section = 'inicio';
        $base = '../../';

        if (defined('BOOKMANAGER_VERCEL')) {
            $base = '/';
        } elseif (dirname($_SERVER['SCRIPT_FILENAME']) === dirname(__DIR__)) {
            $base = './';
        }

        extract($data, EXTR_OVERWRITE);
        require __DIR__ . '/header.php';
        require __DIR__ . '/../views/' . $template . '.php';
        require __DIR__ . '/footer.php';
    }

    public static function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function icon(string $name): string
    {
        return '<i class="bi bi-' . self::e($name) . '" aria-hidden="true"></i>';
    }
}
