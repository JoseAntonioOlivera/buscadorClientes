<?php
// views/clientes/index.php
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Clientes</title>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <style>
    :root {
      --primary: #1976d2;
      --success: #2e7d32;
      --danger: #d32f2f;
      --bg: #f8f9fa;
      --text: #333;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: var(--bg);
      color: var(--text);
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 1000px;
      margin: 0 auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
      margin-bottom: 20px;
    }

    h1 {
      margin: 0;
      font-size: 1.5rem;
      color: var(--primary);
    }

    /* Buscador */
    .search-container {
      flex-grow: 1;
      max-width: 400px;
    }

    .search-input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .btn-nuevo {
      background: var(--success);
      color: #fff;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 4px;
      font-weight: bold;
      font-size: 0.9rem;
    }

    /* Tabla Responsive */
    .table-wrapper {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      min-width: 600px;
    }

    th,
    td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background: #fdfdfd;
      color: #666;
      text-transform: uppercase;
      font-size: 0.8rem;
      letter-spacing: 1px;
    }

    tr:hover {
      background: #f9f9f9;
    }

    .nif-badge {
      background: #e3f2fd;
      color: var(--primary);
      padding: 2px 6px;
      border-radius: 4px;
      font-family: monospace;
      font-weight: bold;
    }

    .actions {
      display: flex;
      gap: 10px;
    }

    .btn-edit {
      color: var(--primary);
      text-decoration: none;
      font-weight: bold;
      font-size: 0.9rem;
    }

    .danger {
      background: none;
      border: none;
      color: var(--danger);
      cursor: pointer;
      font-weight: bold;
      font-size: 0.9rem;
      padding: 0;
    }

    .danger:hover {
      text-decoration: underline;
    }

    @media (max-width: 600px) {
      .top {
        flex-direction: column;
        align-items: stretch;
      }

      .search-container {
        max-width: 100%;
      }

      h1 {
        text-align: center;
      }
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="top">
      <h1>Clientes</h1>

      <!-- Buscador -->
      <div class="search-container">
        <input type="text" id="buscador" class="search-input" oninput="buscar(this.value)" placeholder="Buscar por Nombre o NIF...">
      </div>

      <a href="index.php?action=create" class="btn-nuevo">+ Nuevo Cliente</a>
    </div>

    <?php if (empty($clientes)): ?>
      <p style="text-align:center; color:#999;">No se encontraron clientes.</p>
    <?php else: ?>
      <div class="table-wrapper">
        <table id="tabla-clientes">
          <thead>
            <tr>
              <th>NIF</th>
              <th>Nombre Completo</th>
              <th>Teléfono</th>
              <th>Email</th>
              <th style="width: 120px;">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($clientes as $c): ?>
              <tr>
                <td><span class="nif-badge"><?php echo htmlspecialchars($c['nif']); ?></span></td>
                <td>
                  <strong><?php echo htmlspecialchars($c['nombre']); ?></strong>
                  <?php echo htmlspecialchars($c['apellido']); ?>
                </td>
                <td><?php echo htmlspecialchars($c['telefono'] ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($c['email'] ?: '-'); ?></td>
                <td class="actions">
                  <a class="btn-edit" href="index.php?action=edit&id=<?php echo (int)$c['id']; ?>">Editar</a>

                  <form method="post"
                    action="index.php?action=destroy&id=<?php echo (int)$c['id']; ?>"
                    onsubmit="return confirm('¿Eliminar a <?php echo addslashes($c['nombre'] . ' ' . $c['apellido']); ?>?');">
                    <button class="danger" type="submit">Borrar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</body>

<script>
  function buscar(valor) {
    $.ajax({
      url: 'index.php?action=findByNIF',
      method: 'POST',
      data: {
        nif: valor
      },
      success: function() {
        // Refrescamos la lista para que el badge cambie        
      }
    });
  }
</script>

</html>