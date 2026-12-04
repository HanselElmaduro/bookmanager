<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::e($pageTitle) ?> · BookManager</title>
    <link rel="stylesheet" href="<?= $base ?>assets/vendor/sb-admin.css">
    <link rel="stylesheet" href="<?= $base ?>assets/vendor/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base ?>assets/bookmanager.css">
</head>
<body class="sb-nav-fixed">
    <a href="#contenido" class="visually-hidden-focusable skip-link">Saltar al contenido</a>
    <header class="sb-topnav navbar px-3 px-lg-4" aria-label="Barra superior">
        <a class="navbar-brand m-0" href="<?= $base ?>index.php">
            <span class="brand-mark"><?= View::icon('book-half') ?></span>
            BookManager
        </a>
        <button class="btn menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#layoutSidenav_nav" aria-controls="layoutSidenav_nav"
                aria-label="Abrir menú de navegación">
            <?= View::icon('list') ?>
        </button>
    </header>
    <div id="layoutSidenav">
        <aside id="layoutSidenav_nav" class="offcanvas-lg offcanvas-start" tabindex="-1" aria-labelledby="nav-title">
            <nav class="sb-sidenav app-sidenav" aria-label="Navegación principal">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sidebar-heading">
                            <h2 id="nav-title">Menú</h2>
                            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas"
                                    data-bs-target="#layoutSidenav_nav" aria-label="Cerrar menú"></button>
                        </div>
                        <?php foreach ([
                            'inicio' => ['Inicio', 'grid-1x2', 'index.php'],
                            'tiendas' => ['Tiendas', 'shop', 'views/tiendas/index.php'],
                            'titulos' => ['Títulos', 'journal-bookmark', 'views/titulos/index.php'],
                        ] as $route => [$label, $icon, $link]): ?>
                            <a href="<?= $base . $link ?>" class="nav-link<?= $section === $route ? ' active' : '' ?>"
                                <?= $section === $route ? 'aria-current="page"' : '' ?>>
                                <?= View::icon($icon) ?> <?= View::e($label) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </nav>
        </aside>
        <div id="layoutSidenav_content">
            <main id="contenido" class="app-content" tabindex="-1">
