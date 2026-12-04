<div class="page-heading">
    <div>
        <h1><?= View::e($pageTitle) ?></h1>
        <p><?= View::e($description) ?></p>
    </div>
    <a href="crear.php" class="btn btn-primary">
        <?= View::icon('plus-lg') ?> Crear <?= View::e($singular) ?>
    </a>
</div>

<?php if ($message !== null): ?>
    <div class="alert alert-success d-flex align-items-center gap-2" role="status">
        <?= View::icon('check-circle-fill') ?> <?= View::e($message) ?>
    </div>
<?php endif; ?>

<section class="card app-card" aria-label="Registros de <?= View::e($pageTitle) ?>">
    <div class="card-header app-card-header justify-content-start gap-2">
        <h2>Registros</h2>
        <span class="record-count" aria-label="<?= count($rows) ?> registros"><?= count($rows) ?></span>
    </div>
    <?php if ($rows === []): ?>
        <p class="empty-state">Todavía no hay registros en este módulo.</p>
    <?php else: ?>
        <div class="table-responsive" tabindex="0" role="region" aria-label="Tabla de <?= View::e($pageTitle) ?>">
            <table class="table table-hover app-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col"><?= $isStore ? 'Tienda' : 'Título' ?></th>
                        <?php if ($isStore): ?>
                            <th scope="col">Ubicación</th>
                            <th scope="col">Términos</th>
                        <?php else: ?>
                            <th scope="col">Editorial</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Precio</th>
                        <?php endif; ?>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <?php $id = rawurlencode($row[$key]); ?>
                        <tr>
                            <td><span class="record-code"><?= View::e($row[$key]) ?></span></td>
                            <th scope="row" class="record-name">
                                <?= View::e($row[$nameKey]) ?>
                                <?php if ($isStore && $row['direcc_tienda'] !== ''): ?>
                                    <small class="d-block text-secondary fw-normal"><?= View::e($row['direcc_tienda']) ?></small>
                                <?php endif; ?>
                            </th>
                            <?php if ($isStore): ?>
                                <td><?= View::e(implode(', ', array_filter([$row['ciudad'], $row['estado'], $row['pais']], 'strlen'))) ?></td>
                                <td class="text-nowrap"><?= View::e($row['terminos'] ?: '—') ?></td>
                            <?php else: ?>
                                <td><?= View::e($row['nombre_pub'] ?? $row['id_pub']) ?></td>
                                <td><?= View::e($row['tipo']) ?></td>
                                <td class="text-nowrap"><?= $row['precio'] === null ? '—' : '$' . number_format((float) $row['precio'], 2) ?></td>
                            <?php endif; ?>
                            <td class="text-end text-nowrap">
                                <a href="editar.php?id=<?= $id ?>" class="btn btn-sm action-edit"
                                   aria-label="Editar <?= View::e($row[$nameKey]) ?>"><?= View::icon('pencil') ?> Editar</a>
                                <a href="eliminar.php?id=<?= $id ?>" class="btn btn-sm action-delete"
                                   aria-label="Eliminar <?= View::e($row[$nameKey]) ?>"><?= View::icon('trash3') ?> Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
