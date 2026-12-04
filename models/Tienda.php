<?php

declare(strict_types=1);

final class Tienda extends Modelo
{
    private const FIELDS = [
        'id_tienda' => ['label' => 'Código de tienda', 'max' => 4, 'required' => true, 'code' => true],
        'nombre_tienda' => ['label' => 'Nombre de la tienda', 'max' => 40, 'required' => true, 'wide' => true],
        'direcc_tienda' => ['label' => 'Dirección', 'max' => 40, 'wide' => true],
        'ciudad' => ['label' => 'Ciudad', 'max' => 15],
        'estado' => ['label' => 'Estado o provincia', 'max' => 2],
        'pais' => ['label' => 'País', 'max' => 3, 'help' => 'Código de hasta 3 caracteres, como DOM.'],
        'cod_postal' => ['label' => 'Código postal', 'max' => 5],
        'terminos' => ['label' => 'Términos de pago', 'max' => 6, 'help' => 'Por ejemplo, Net 30.'],
    ];

    public function fields(): array
    {
        return self::FIELDS;
    }

    public function count(): int
    {
        return (int) $this->execute('SELECT COUNT(*) FROM tiendas')->fetchColumn();
    }

    public function getAll(): array
    {
        return $this->execute('SELECT * FROM tiendas ORDER BY nombre_tienda, id_tienda')->fetchAll();
    }

    public function getById(string $id): ?array
    {
        return $this->execute('SELECT * FROM tiendas WHERE id_tienda = :id', ['id' => $id])->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $this->execute(
            'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)',
            $data
        );
    }

    public function update(string $id, array $data): bool
    {
        $data['id_tienda'] = $id;
        return $this->execute(
            'UPDATE tiendas SET nombre_tienda = :nombre_tienda, direcc_tienda = :direcc_tienda,
             ciudad = :ciudad, estado = :estado, pais = :pais, cod_postal = :cod_postal, terminos = :terminos
             WHERE id_tienda = :id_tienda',
            $data
        )->rowCount() === 1;
    }

    public function delete(string $id): bool
    {
        return $this->execute('DELETE FROM tiendas WHERE id_tienda = :id', ['id' => $id])->rowCount() === 1;
    }
}
