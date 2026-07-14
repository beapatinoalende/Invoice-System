<?php

$stmt = $db->prepare("INSERT INTO facturas () VALUES ()");
if ($stmt->execute()) {
    $id = $stmt->insert_id;
    header("Location: index.php?r=add-product&id_fac=$id");
    exit;
}

alert_and_redirect("Ocurrió un error", "index.php");
?>
