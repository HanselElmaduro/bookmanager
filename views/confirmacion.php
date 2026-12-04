<a class="back-link" href="index.php"><?= View::icon('arrow-left') ?> Volver al listado</a>
<div class="page-heading"><h1><?= View::e($pageTitle) ?></h1></div>

<section class="card app-card confirmation-card">
    <form method="post" class="card-body">
        <input type="hidden" name="_csrf" value="<?= View::e(Http::csrfToken()) ?>">
        <span class="confirmation-icon"><?= View::icon('trash3') ?></span>
        <h2>¿Eliminar este registro?</h2>
        <p><strong><?= View::e($name) ?></strong> <span class="record-code"><?= View::e($id) ?></span></p>
        <p class="text-secondary">Esta acción es permanente.</p>
        <div class="form-actions">
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-danger">Confirmar eliminación</button>
        </div>
    </form>
</section>
