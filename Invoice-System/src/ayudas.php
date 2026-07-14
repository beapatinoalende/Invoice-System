<?php

function alert_and_redirect(string $message, string $url = "index.php")
{
    echo "<script>alert('" . addslashes($message) . "'); window.location.href='$url';</script>";
}

function calcular_iva(float $subtotal, float $iva = 0.21): array
{
    $iva_value = $subtotal * $iva;
    $total = $subtotal + $iva_value;

    return ["iva" => $iva_value, "total" => $total];
}

?>
