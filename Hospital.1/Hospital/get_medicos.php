<?php
include 'conexion.php';
$id_especialidad = intval($_GET['especialidad']);
$query = "SELECT id_medico, nombre, apellido FROM medico WHERE id_especialidad = $id_especialidad";
$result = $conn->query($query);
$medicos = [];
while ($row = $result->fetch_assoc()) {
    $medicos[] = $row;
}
header('Content-Type: application/json');
echo json_encode($medicos);
