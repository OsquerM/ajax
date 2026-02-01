<?php
// conexion.php

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "kiosko";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8"); 
// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
