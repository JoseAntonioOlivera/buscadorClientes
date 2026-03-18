<?php
// model/Cliente.php

require_once __DIR__ . '/../../config.php';

class Cliente
{
    // Reglas: nombre, apellido y nif obligatorios.
    public static function validate(array $data): array
    {
        $errors = [];
        if (empty(trim($data['nombre'] ?? ''))) $errors['nombre'] = 'El nombre es obligatorio.';
        if (empty(trim($data['apellido'] ?? ''))) $errors['apellido'] = 'El apellido es obligatorio.';
        if (empty(trim($data['nif'] ?? ''))) $errors['nif'] = 'El NIF es obligatorio.';

        return $errors;
    }

    // Listar todos los clientes
    public static function all(): array
    {
        $stmt = db()->query("SELECT id, nombre, apellido, nif, telefono, email FROM clientes ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar un cliente por id
    public static function find(int $id): ?array
    {
        $stmt = db()->prepare("SELECT id, nombre, apellido, nif, telefono, email FROM clientes WHERE id = :id");
        $stmt->execute([':id' => $id]);

        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        return $cliente ?: null;
    }

    // Crear un cliente
    public static function create(array $data): void
    {
        $stmt = db()->prepare("
            INSERT INTO clientes (nombre, apellido, nif, telefono, email)
            VALUES (:nombre, :apellido, :nif, :telefono, :email)
        ");

        $stmt->execute([
            ':nombre'   => trim($data['nombre']),
            ':apellido' => trim($data['apellido']),
            ':nif'      => strtoupper(trim($data['nif'])),
            ':telefono' => trim($data['telefono'] ?? ''),
            ':email'    => trim($data['email'] ?? ''),
        ]);
    }

    // Actualizar un cliente
    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare("
            UPDATE clientes
            SET nombre = :nombre, apellido = :apellido, nif = :nif, telefono = :telefono, email = :email
            WHERE id = :id
        ");

        $stmt->execute([
            ':id'       => $id,
            ':nombre'   => trim($data['nombre']),
            ':apellido' => trim($data['apellido']),
            ':nif'      => strtoupper(trim($data['nif'])),
            ':telefono' => trim($data['telefono'] ?? ''),
            ':email'    => trim($data['email'] ?? ''),
        ]);
    }

    // Borrar un cliente
    public static function delete(int $id): void
    {
        $stmt = db()->prepare("DELETE FROM clientes WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public static function findByNIF(string $nif): ?array
    {
        $stmt = db()->prepare("SELECT id, nombre, apellido, nif, telefono, email FROM clientes WHERE nif = :nif");
        $stmt->execute([':nif' => $nif]);

        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        return $cliente ?: null;
    }
}