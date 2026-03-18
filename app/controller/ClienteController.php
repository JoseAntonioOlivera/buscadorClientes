<?php
// controller/ClienteController.php

require_once __DIR__ . '/../model/Cliente.php';

class ClienteController
{
    // Muestra el listado de clientes
    public function index(): void
    {
        $clientes = Cliente::all();
        require __DIR__ . '/../views/clientes/index.php';
    }

    // Muestra el formulario de creación
    public function create(array $old = [], array $errors = []): void
    {
        require __DIR__ . '/../views/clientes/create.php';
    }

    // Procesa el formulario de creación (POST)
    public function store(array $post): void
    {
        // Validación de nombre, apellido y nif en el modelo
        $errors = Cliente::validate($post);

        if (!empty($errors)) {
            $this->create($post, $errors);
            return;
        }

        Cliente::create($post);

        header('Location: index.php?action=index');
        exit;
    }

    // Muestra el formulario de edición
    public function edit(int $id, array $old = [], array $errors = []): void
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            echo "Cliente no encontrado";
            return;
        }

        require __DIR__ . '/../views/clientes/edit.php';
    }

    // Procesa el formulario de edición (POST)
    public function update(int $id, array $post): void
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            echo "Cliente no encontrado";
            return;
        }

        $errors = Cliente::validate($post);

        if (!empty($errors)) {
            $this->edit($id, $post, $errors);
            return;
        }

        Cliente::update($id, $post);

        header('Location: index.php?action=index');
        exit;
    }

    // Borrar (POST)
    public function destroy(int $id): void
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            echo "Cliente no encontrado";
            return;
        }

        Cliente::delete($id);

        header('Location: index.php?action=index');
        exit;
    }
}