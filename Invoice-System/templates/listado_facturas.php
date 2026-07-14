<?php

$resultado = $db->query("SELECT * FROM facturas ORDER BY id_fac DESC");

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Listado Facturas</title>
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
            <a class="nav-link fs-5" href="index.php?r=create">Nueva Factura</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active fs-5" href="index.php?r=list">Listar Facturas</a>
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

  <center>
    <br>
    <div class="container" style="width: 500px">
      <h2>Listado de Facturas</h2>
      <table class="table table-striped text-center align-middle">
        <thead class="table-dark">
          <tr>
            <th>Nº Factura</th>
            <th>Fecha</th>
            <th>Ver</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($resultado as $fila): ?>
          <?php
            $id = $fila["id_fac"];
            $fecha = $fila["fecha_fac"];
            $fechaesp = date('d-m-Y', strtotime($fecha));
          ?>
          <tr>
            <td class="text-center"><?= $id ?></td>
            <td class="text-center"><?= $fechaesp ?></td>
            <td class="text-center">
              <a href="index.php?r=view&id_fac=<?= $id ?>" class="btn btn-dark btn-lg">
                <i class="bi bi-search"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <br>
    <a href="index.php?r=create" class="btn btn-dark btn-lg">Crear nueva factura</a>
  </center>
</body>
</html>
