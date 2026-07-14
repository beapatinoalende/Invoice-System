<?php

$id = isset($_GET["id_fac"]) ? intval($_GET["id_fac"]) : 0;

if ($_SERVER["REQUEST_METHOD"] === "POST" && $id) {
    $nombre = $_POST["nombre"] ?? "";
    $precio = $_POST["precio"] ?? 0;
    $cantidad = $_POST["cantidad"] ?? 0;

    $stmt = $db->prepare(
        "INSERT INTO detalle (id_fac, cantidad_det, precio_det, nombre_det) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("iids", $id, $cantidad, $precio, $nombre);
    $stmt->execute();
    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nueva Factura</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <div class="collapse navbar-collapse" id="navbarNav">
         <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active fs-5" href="index.php?r=create">Nueva Factura</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-5" href="index.php?r=list">Listar Facturas</a>
          </li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link fs-5" href="index.php">
              <i class="bi bi-box-arrow-left"></i> Salir
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <h2 class="text-center mb-4">Añadir Producto a Factura #<?= $id ?></h2>

    <form method="post" class="mx-auto" style="max-width: 500px;">
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre del Producto</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
      </div>
      <div class="mb-3">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" class="form-control" id="precio" name="precio" min="0" step="0.01" required>
      </div>
      <div class="mb-4">
        <label for="cantidad" class="form-label">Cantidad</label>
        <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" required>
      </div>
      <div class="d-grid gap-2 d-md-flex justify-content-md-between">
        <button type="submit" class="btn btn-dark">Añadir Producto</button>
        <a href="index.php?r=view&id_fac=<?= $id ?>" class="btn btn-outline-dark">Ver Factura</a>
      </div>
    </form>
  </div>
</body>
</html>
