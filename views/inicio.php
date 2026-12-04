<div class="page-heading">
    <div>
        <h1>Inicio</h1>
        <p>Resumen de la librería y su red de distribución.</p>
    </div>
</div>

<section class="row g-3 g-xl-4 mb-4" aria-label="Resumen del inventario">
    <?php foreach ([
        ['Títulos', $totalTitulos, 'journal-bookmark', 'catalogo', 'views/titulos/index.php'],
        ['Tiendas', $totalTiendas, 'shop', 'tienda', 'views/tiendas/index.php'],
        ['Editoriales', $totalEditoriales, 'building', 'editorial', null],
    ] as [$label, $total, $icon, $variant, $href]): ?>
        <div class="col-md-4">
            <div class="card app-card metric-card h-100">
                <div class="card-body">
                    <div class="metric-icon metric-<?= $variant ?>"><?= View::icon($icon) ?></div>
                    <div>
                        <div class="metric-label"><?= View::e($label) ?></div>
                        <div class="metric-number"><?= View::e($total) ?></div>
                    </div>
                    <?php if ($href !== null): ?>
                        <a href="<?= $href ?>" class="stretched-link card-arrow" aria-label="Ir a <?= View::e($label) ?>">
                            <?= View::icon('arrow-up-right') ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<section class="card app-card">
    <div class="card-header app-card-header">
        <h2>Vista previa del catálogo</h2>
        <a class="btn btn-outline-primary btn-sm" href="views/titulos/index.php">
            Ver todos <?= View::icon('arrow-right') ?>
        </a>
    </div>
    <?php if ($titulos === []): ?>
        <p class="empty-state">Todavía no hay libros registrados.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table app-table align-middle mb-0">
                <thead>
                    <tr><th scope="col">Título</th><th scope="col">Editorial</th><th scope="col">Precio</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($titulos as $titulo): ?>
                        <tr>
                            <td class="record-name"><?= View::e($titulo['titulo']) ?></td>
                            <td><?= View::e($titulo['nombre_pub'] ?? $titulo['id_pub']) ?></td>
                            <td class="text-nowrap"><?= $titulo['precio'] === null ? 'Sin precio' : '$' . number_format((float) $titulo['precio'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
