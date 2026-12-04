<a class="back-link" href="index.php"><?= View::icon('arrow-left') ?> Volver al listado</a>
<div class="page-heading">
    <div>
        <h1><?= View::e($pageTitle) ?></h1>
        <?php if ($editing): ?>
            <p>Registro <?= View::e($values[$key]) ?></p>
        <?php endif; ?>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger" role="alert">Corrige los campos marcados para guardar el registro.</div>
<?php endif; ?>

<section class="card app-card form-card" aria-label="Datos del registro">
    <form method="post" class="card-body">
        <input type="hidden" name="_csrf" value="<?= View::e(Http::csrfToken()) ?>">
        <p class="form-caption">Los campos marcados con * son obligatorios.</p>
        <div class="row g-3 g-lg-4">
            <?php foreach ($fields as $name => $field): ?>
                <?php
                $type = $field['type'] ?? 'text';
                $value = $values[$name] ?? '';
                $error = $errors[$name] ?? null;
                $required = !empty($field['required']);
                $readOnly = $editing && $name === $key;
                $helper = $readOnly ? 'El código identifica el registro.' : ($field['help'] ?? null);
                $description = $error !== null ? $name . '-error' : ($helper ? $name . '-help' : '');
                ?>
                <div class="<?= !empty($field['wide']) ? 'col-12' : 'col-12 col-md-6' ?>">
                    <label class="form-label" for="<?= $name ?>">
                        <?= View::e($field['label']) ?><?= $required && !$readOnly ? ' *' : '' ?>
                    </label>
                    <?php if ($type === 'select'): ?>
                        <select id="<?= $name ?>" name="<?= $name ?>"
                            class="form-select<?= $error !== null ? ' is-invalid' : '' ?>"
                            <?= $required ? 'required' : '' ?> <?= $error !== null ? 'aria-invalid="true"' : '' ?>
                            <?= $description !== '' ? 'aria-describedby="' . $description . '"' : '' ?>>
                            <option value="">Selecciona una opción</option>
                            <?php foreach ($field['options'] as $optionValue => $label): ?>
                                <option value="<?= View::e($optionValue) ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>>
                                    <?= View::e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php elseif ($type === 'textarea'): ?>
                        <textarea id="<?= $name ?>" name="<?= $name ?>" rows="3" maxlength="<?= $field['max'] ?>"
                            class="form-control<?= $error !== null ? ' is-invalid' : '' ?>"
                            <?= $error !== null ? 'aria-invalid="true" aria-describedby="' . $description . '"' : '' ?>><?= View::e($value) ?></textarea>
                    <?php else: ?>
                        <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>" value="<?= View::e($value) ?>"
                            class="form-control<?= $error !== null ? ' is-invalid' : '' ?>"
                            <?= isset($field['max']) ? 'maxlength="' . $field['max'] . '"' : '' ?>
                            <?= $type === 'number' ? 'min="0" step="' . $field['step'] . '"' : '' ?>
                            <?= $type === 'datetime-local' ? 'step="1"' : '' ?>
                            <?= $required && !$readOnly ? 'required' : '' ?> <?= $readOnly ? 'readonly' : '' ?>
                            <?= $error !== null ? 'aria-invalid="true"' : '' ?>
                            <?= $description !== '' ? 'aria-describedby="' . $description . '"' : '' ?>>
                    <?php endif; ?>
                    <?php if ($error !== null): ?>
                        <div class="invalid-feedback" id="<?= $name ?>-error"><?= View::e($error) ?></div>
                    <?php elseif ($helper !== null): ?>
                        <div class="form-text" id="<?= $name ?>-help"><?= View::e($helper) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Guardar cambios' : 'Crear ' . View::e($singular) ?></button>
        </div>
    </form>
</section>
