<?php

function db_connect(): mysqli
{
    global $DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME;

    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
    if ($conn->connect_error) {
        die("DB connection error: " . $conn->connect_error);
    }

    return $conn;
}

?>
