<?php

declare(strict_types=1);

final class Titulo extends Modelo
{
    private const FIELDS = [
        'id_titulo' => ['label' => 'Código de título', 'max' => 6, 'required' => true, 'code' => true],
        'titulo' => ['label' => 'Título del libro', 'max' => 60, 'required' => true, 'wide' => true],
        'tipo' => ['label' => 'Categoría', 'max' => 15, 'required' => true],
        'id_pub' => ['label' => 'Editorial', 'type' => 'select', 'required' => true],
        'precio' => ['label' => 'Precio', 'type' => 'number', 'step' => '0.01'],
        'avance' => ['label' => 'Anticipo', 'type' => 'number', 'step' => '0.01'],
        'total_ventas' => ['label' => 'Total de ventas', 'type' => 'number', 'step' => '1'],
        'fecha_pub' => ['label' => 'Fecha y hora de publicación', 'type' => 'datetime-local', 'required' => true],
        'contrato' => ['label' => 'Contrato', 'type' => 'select', 'required' => true, 'options' => ['0' => 'No', '1' => 'Sí']],
        'notas' => ['label' => 'Notas', 'max' => 255, 'type' => 'textarea', 'wide' => true],
    ];

    public function fields(): array
    {
        $fields = self::FIELDS;
        $fields['id_pub']['options'] = array_column($this->getPublicadores(), 'nombre_pub', 'id_pub');

        return $fields;
    }

    public function getPublicadores(): array
    {
        return $this->execute('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub, id_pub')->fetchAll();
    }

    public function countPublicadores(): int
    {
        return (int) $this->execute('SELECT COUNT(*) FROM publicadores')->fetchColumn();
    }

    public function count(): int
    {
        return (int) $this->execute('SELECT COUNT(*) FROM titulos')->fetchColumn();
    }

    public function getAll(): array
    {
        return $this->execute(
            'SELECT t.*, p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON p.id_pub = t.id_pub
             ORDER BY t.titulo, t.id_titulo'
        )->fetchAll();
    }

    public function getById(string $id): ?array
    {
        return $this->execute('SELECT * FROM titulos WHERE id_titulo = :id', ['id' => $id])->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $this->execute(
            'INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
             VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)',
            $data
        );
    }

    public function update(string $id, array $data): bool
    {
        $data['id_titulo'] = $id;
        return $this->execute(
            'UPDATE titulos SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub, precio = :precio,
             avance = :avance, total_ventas = :total_ventas, notas = :notas, fecha_pub = :fecha_pub,
             contrato = :contrato WHERE id_titulo = :id_titulo',
            $data
        )->rowCount() === 1;
    }

    public function delete(string $id): bool
    {
        return $this->execute('DELETE FROM titulos WHERE id_titulo = :id', ['id' => $id])->rowCount() === 1;
    }
}
