<?php

declare(strict_types=1);

define('BOOKMANAGER_VERCEL', true);

ini_set('display_errors', '0');
ini_set('log_errors', '1');

header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');

$page = $_GET['bm_page'] ?? '';
if ($page !== 'index.php' && (
    !is_string($page)
    || !preg_match('~\Aviews/(tiendas|titulos)/(index|crear|editar|eliminar)\.php\z~', $page)
)) {
    http_response_code(404);
    exit('Página no encontrada.');
}

if (!getenv('BOOKMANAGER_DB_HOST')) {
    http_response_code(503);
    exit('BookManager está pendiente de conectar a la base de datos.');
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';
if (!Http::isPost() && !str_ends_with($page, 'index.php')) {
    Http::csrfToken();
}

require dirname(__DIR__) . '/' . $page;
