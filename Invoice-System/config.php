<?php

if (file_exists(__DIR__ . "/.env")) {
    foreach (file(__DIR__ . "/.env") as $line) {
        $line = trim($line);
        if ($line === "" || str_starts_with($line, "#") || !str_contains($line, "=")) {
            continue;
        }
        [$key, $value] = array_map("trim", explode("=", $line, 2));
        putenv("$key=$value");
    }
}

$DB_HOST = getenv("DB_HOST") ?: "localhost";
$DB_USER = getenv("DB_USER") ?: "root";
$DB_PASSWORD = getenv("DB_PASSWORD") ?: "";
$DB_NAME = getenv("DB_NAME") ?: "facturacion";

?>
