<?php

require_once __DIR__ . "/../src/arranque.php";

$route = $_GET["r"] ?? "home";

switch ($route) {
    case "create":
        require __DIR__ . "/../templates/nueva_factura.php";
        break;
    case "add-product":
        require __DIR__ . "/../templates/anadir_producto.php";
        break;
    case "list":
        require __DIR__ . "/../templates/listado_facturas.php";
        break;
    case "view":
        require __DIR__ . "/../templates/ver_factura.php";
        break;
    default:
        require __DIR__ . "/../templates/index.php";
        break;
}

?>
