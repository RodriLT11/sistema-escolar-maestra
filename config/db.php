<?php
/* CONFIGURACIÓN BASE DE DATOS */

$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "school";

/* CONEXIÓN */
$conn = new mysqli($host, $user, $pass, $db);

/* VALIDAR CONEXIÓN */
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

/* CHARSET */
$conn->set_charset("utf8mb4");
