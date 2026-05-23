<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: inicio.php");
    exit();
}

// Configuración de la base de datos
$host = "localhost";
$user = "root";   // tu usuario de MySQL
$pass = "1234";       // tu contraseña de MySQL
$db   = "Hospital"; // nombre de tu base de datos

$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}

// Consulta para traer los turnos con la info del paciente y del médico
$sql = "SELECT 
            t.id_turno, 
            p.nombre AS paciente_nombre, 
            p.apellido AS paciente_apellido, 
            m.nombre AS medico_nombre, 
            m.apellido AS medico_apellido, 
            e.nombre AS especialidad,
            a.fecha, 
            a.hora, 
            t.motivo_consulta, 
            t.estado, 
            t.fecha_reserva
        FROM turnos t
        INNER JOIN paciente p ON t.id_paciente = p.id_paciente
        INNER JOIN agenda a ON t.id_agenda = a.id_agenda
        INNER JOIN medico m ON a.id_medico = m.id_medico
        INNER JOIN especialidades e ON m.id_especialidad = e.id_especialidad
        ORDER BY a.fecha, a.hora";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Turnos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        a { text-decoration: none; color: #007BFF; margin: 0 5px; }
        a:hover { text-decoration: underline; }
        .acciones { display: flex; justify-content: center; }
    </style>
</head>
<body>

    <h1>Gestión de Turnos</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Paciente</th>
            <th>Médico</th>
            <th>Especialidad</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Motivo Consulta</th>
            <th>Estado</th>
            <th>Fecha Reserva</th>
            <th>Acciones</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id_turno'] ?></td>
                    <td><?= $row['paciente_nombre'] . " " . $row['paciente_apellido'] ?></td>
                    <td><?= $row['medico_nombre'] . " " . $row['medico_apellido'] ?></td>
                    <td><?= $row['especialidad'] ?></td>
                    <td><?= $row['fecha'] ?></td>
                    <td><?= $row['hora'] ?></td>
                    <td><?= $row['motivo_consulta'] ?></td>
                    <td><?= $row['estado'] ?></td>
                    <td><?= $row['fecha_reserva'] ?></td>
                    <td class="acciones">
                        <a href="editar_turno.php?id=<?= $row['id_turno'] ?>">✏️ Editar</a>
                        <a href="eliminar_turno.php?id=<?= $row['id_turno'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este turno?')">🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="10">No hay turnos registrados.</td></tr>
        <?php endif; ?>
    </table>

    <br>
    <a href="agregar_turno.php">➕ Agregar Turno</a>

</body>
</html>

<?php $conn->close(); ?>
