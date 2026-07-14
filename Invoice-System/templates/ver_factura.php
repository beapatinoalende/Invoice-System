<?php

$id = isset($_GET["id_fac"]) ? intval($_GET["id_fac"]) : 0;
$resultado = null;

if ($id) {
    $stmt = $db->prepare(
        "SELECT nombre_det, precio_det, cantidad_det FROM detalle WHERE id_fac = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ver Factura</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <style>
    .importe { text-align: right; font-weight: bold; width: 150px; white-space: nowrap; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <div class="collapse navbar-collapse" id="navbarNav">
         <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link fs-5" href="index.php?r=create">Nueva Factura</a>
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

  <?php if ($resultado): ?>
  <div class="container mt-4">
    <h2 class="text-center mb-4">Factura #<?= $id ?></h2>
    <table class="table table-bordered text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>Producto</th>
          <th>Precio</th>
          <th>Cantidad</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
      <?php
        $totalsiniva = 0;
        $iva = 0;
        $total = 0;
        foreach ($resultado as $fila) {
            $nombre = $fila["nombre_det"];
            $precio = $fila["precio_det"];
            $cantidad = $fila["cantidad_det"];
            $subtotal = $precio * $cantidad;
            $totalsiniva += $subtotal;
            $calc = calcular_iva($subtotal);
            $iva += $calc["iva"];
            $total = $totalsiniva + $iva;
      ?>
        <tr>
          <td class="text-center"><?= $nombre ?></td>
          <td class="text-center"><?= number_format($precio, 2) ?> €</td>
          <td class="text-center"><?= $cantidad ?></td>
          <td class="text-center"><?= number_format($subtotal, 2) ?> €</td>
        </tr>
      <?php } ?>
        <tr>
          <th colspan="3" class="text-end fw-bold">Total sin IVA</th>
          <td class="fw-bold"><?= number_format($totalsiniva, 2) ?> €</td>
        </tr>
        <tr>
          <th colspan="3" class="text-end fw-bold">IVA</th>
          <td class="fw-bold"><?= number_format($iva, 2) ?> €</td>
        </tr>
        <tr>
          <th colspan="3" class="text-end fw-bold">Importe Total</th>
          <td class="table-dark fw-bold"><?= number_format($total, 2) ?> €</td>
        </tr>
      </tbody>
    </table>
    <div class="text-end" style="margin-top: 80px;">
      <a href="index.php?r=list" class="btn btn-dark btn-lg">
        <i class="bi bi-arrow-return-left"></i> Volver
      </a>
    </div>
  </div>
  <?php endif; ?>
</body>
</html>
