<?php
include 'conexion.php';
$id_medico = intval($_GET['medico']);
$query = "SELECT id_agenda, fecha, hora FROM agenda WHERE id_medico = $id_medico AND estado = 'disponible'";
$result = $conn->query($query);
$horarios = [];
while ($row = $result->fetch_assoc()) {
    $horarios[] = $row;
}
header('Content-Type: application/json');
echo json_encode($horarios);
