<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$db = (new Database())->connect();
$tiendas = new Tienda($db);
$titulos = new Titulo($db);

View::render('inicio', [
    'totalTiendas' => $tiendas->count(),
    'totalTitulos' => $titulos->count(),
    'totalEditoriales' => $titulos->countPublicadores(),
    'titulos' => array_slice($titulos->getAll(), 0, 4),
]);
