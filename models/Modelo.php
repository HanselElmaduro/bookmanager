<?php

declare(strict_types=1);

abstract class Modelo
{
    public function __construct(private PDO $db)
    {
    }

    abstract public function fields(): array;
    abstract public function count(): int;
    abstract public function getAll(): array;
    abstract public function getById(string $id): ?array;
    abstract public function create(array $data): void;
    abstract public function update(string $id, array $data): bool;
    abstract public function delete(string $id): bool;

    protected function execute(string $sql, array $parameters = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parameters);

        return $stmt;
    }
}
