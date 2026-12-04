<?php

declare(strict_types=1);

final class CrudController
{
    private Modelo $model;
    private string $key;
    private string $nameKey;
    private string $singular;

    public function __construct(private string $section)
    {
        $db = (new Database())->connect();

        if ($section === 'tiendas') {
            $this->model = new Tienda($db);
            $this->key = 'id_tienda';
            $this->nameKey = 'nombre_tienda';
            $this->singular = 'tienda';
        } else {
            $this->model = new Titulo($db);
            $this->key = 'id_titulo';
            $this->nameKey = 'titulo';
            $this->singular = 'título';
        }
    }

    public function index(): void
    {
        $isStore = $this->section === 'tiendas';
        $message = match (Http::takeFlash($this->section)) {
            'created' => 'Registro creado correctamente.',
            'updated' => 'Cambios guardados correctamente.',
            'deleted' => 'Registro eliminado correctamente.',
            default => null,
        };

        View::render('listado', [
            'section' => $this->section,
            'pageTitle' => $isStore ? 'Tiendas' : 'Títulos',
            'description' => $isStore ? 'Gestiona los puntos de distribución de la librería.' : 'Gestiona los libros y sus editoriales en un solo lugar.',
            'singular' => $this->singular,
            'isStore' => $isStore,
            'rows' => $this->model->getAll(),
            'key' => $this->key,
            'nameKey' => $this->nameKey,
            'message' => $message,
        ]);
    }

    public function form(bool $editing = false): void
    {
        $record = $editing ? $this->findRecord() : [];
        $fields = $this->model->fields();
        $pageTitle = ($editing ? 'Editar ' : 'Crear ') . $this->singular;
        $errors = [];
        $values = $record;

        if (isset($values['fecha_pub'])) {
            $values['fecha_pub'] = str_replace(' ', 'T', $values['fecha_pub']);
        }

        if (!$editing && $this->section === 'titulos') {
            $values['contrato'] = '0';
        }

        if (Http::isPost()) {
            Http::verifyCsrf();
            $editableFields = $fields;

            if ($editing) {
                unset($editableFields[$this->key]);
            }

            [$values, $data, $errors] = FormInput::read($editableFields, $_POST);

            if ($editing) {
                $values[$this->key] = $record[$this->key];
            }

            if ($errors === []) {
                $errors = $this->save($editing, $record, $data);
            }

            http_response_code(422);
        }

        View::render('formulario', [
            'section' => $this->section,
            'pageTitle' => $pageTitle,
            'editing' => $editing,
            'singular' => $this->singular,
            'fields' => $fields,
            'values' => $values,
            'errors' => $errors,
            'key' => $this->key,
        ]);
    }

    public function delete(): void
    {
        $record = $this->findRecord();

        if (Http::isPost()) {
            Http::verifyCsrf();

            if (!$this->model->delete($record[$this->key])) {
                $this->missingRecord();
            }

            $this->finish('deleted');
        }

        View::render('confirmacion', [
            'section' => $this->section,
            'pageTitle' => 'Eliminar ' . $this->singular,
            'singular' => $this->singular,
            'name' => $record[$this->nameKey],
            'id' => $record[$this->key],
        ]);
    }

    private function findRecord(): array
    {
        $id = $_GET['id'] ?? '';

        if (is_string($id) && $id !== '' && strlen($id) <= 24) {
            $record = $this->model->getById($id);

            if ($record !== null) {
                return $record;
            }
        }

        $this->missingRecord();
    }

    private function missingRecord(): void
    {
        Http::error(404, 'Registro no encontrado', 'Es posible que el registro haya sido eliminado o que el enlace haya cambiado.');
        exit;
    }

    private function save(bool $editing, array $record, array $data): array
    {
        try {
            if ($editing) {
                if (!$this->model->update($record[$this->key], $data)) {
                    $this->missingRecord();
                }

                $this->finish('updated');
            }

            $this->model->create($data);
            $this->finish('created');
        } catch (PDOException $exception) {
            $driverCode = $exception->errorInfo[1] ?? null;

            if ($driverCode === 1062) {
                return [$this->key => 'Ya existe un registro con este código.'];
            }

            if ($driverCode === 1452 && $this->section === 'titulos') {
                return ['id_pub' => 'La editorial seleccionada ya no está disponible.'];
            }

            throw $exception;
        }
    }

    private function finish(string $status): void
    {
        Http::setFlash($this->section, $status);
        Http::redirect('index.php');
        exit;
    }
}
