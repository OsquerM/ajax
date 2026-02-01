<?php
header('Content-Type: application/json');

// Incluir conexión
include 'conexion.php';

// Obtener la sección desde GET
$seccion = isset($_GET['seccion']) ? $_GET['seccion'] : 'entrantes';

// Preparar la consulta para evitar inyección SQL
$sql = "SELECT nombre, imagen, precio FROM temporales WHERE seccion = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $seccion);
$stmt->execute();
$result = $stmt->get_result();

$platos = [];
while($row = $result->fetch_assoc()){
    $platos[] = $row;
}

// Devolver JSON
echo json_encode($platos);

// Cerrar conexión
$conn->close();
?>
