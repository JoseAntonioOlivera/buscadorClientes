<?php
// views/clientes/edit.php
$old = $old ?? [];
$errors = $errors ?? [];

// Decide qué valor mostrar: el enviado con errores (old) o el de la BD (cliente)
function val(string $key, array $cliente, array $old): string {
    return (string)($old[$key] ?? $cliente[$key] ?? '');
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Cliente</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
    .container { max-width: 500px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    
    h1 { font-size: 1.4rem; color: #1976d2; margin-top: 0; }
    label { display: block; margin-top: 15px; font-weight: 600; color: #555; font-size: 0.9rem; }
    
    input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 1rem; }
    input:focus { border-color: #1976d2; outline: none; box-shadow: 0 0 0 2px rgba(25,118,210,0.1); }
    
    .error { color: #d32f2f; font-size: 0.85rem; margin-top: 5px; font-weight: bold; }
    
    .btn-submit { width: 100%; margin-top: 25px; padding: 12px; background: #1976d2; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 1rem; transition: background 0.2s; }
    .btn-submit:hover { background: #1565c0; }
    
    .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #666; font-size: 0.9rem; }
    .back-link:hover { color: #1976d2; }
    
    .row { display: flex; gap: 15px; }
    .row > label { flex: 1; }
  </style>
</head>
<body>

<div class="container">
  <a class="back-link" href="index.php?action=index">← Volver al listado</a>
  <h1>Editar Cliente #<?php echo (int)$cliente['id']; ?></h1>

  <form method="post" action="index.php?action=update&id=<?php echo (int)$cliente['id']; ?>">
    
    <div class="row">
      <label>
        Nombre *
        <input name="nombre" value="<?php echo htmlspecialchars(val('nombre', $cliente, $old)); ?>">
        <?php if (isset($errors['nombre'])): ?>
          <div class="error"><?php echo htmlspecialchars($errors['nombre']); ?></div>
        <?php endif; ?>
      </label>

      <label>
        Apellido *
        <input name="apellido" value="<?php echo htmlspecialchars(val('apellido', $cliente, $old)); ?>">
        <?php if (isset($errors['apellido'])): ?>
          <div class="error"><?php echo htmlspecialchars($errors['apellido']); ?></div>
        <?php endif; ?>
      </label>
    </div>

    <label>
      NIF / DNI *
      <input name="nif" value="<?php echo htmlspecialchars(val('nif', $cliente, $old)); ?>" placeholder="Ej: 12345678X">
      <?php if (isset($errors['nif'])): ?>
        <div class="error"><?php echo htmlspecialchars($errors['nif']); ?></div>
      <?php endif; ?>
    </label>

    <label>
      Teléfono
      <input name="telefono" type="tel" value="<?php echo htmlspecialchars(val('telefono', $cliente, $old)); ?>">
    </label>

    <label>
      Email
      <input name="email" type="email" value="<?php echo htmlspecialchars(val('email', $cliente, $old)); ?>">
    </label>

    <button type="submit" class="btn-submit">Actualizar Cliente</button>
  </form>
</div>

</body>
</html>
