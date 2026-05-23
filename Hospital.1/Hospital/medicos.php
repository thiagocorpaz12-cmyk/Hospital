<?php
include("conexion.php");

// AGREGAR
if (isset($_POST['agregar'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $apellido = $conn->real_escape_string($_POST['apellido']);
    $dni = $conn->real_escape_string($_POST['dni']);
    $id_especialidad = (int)$_POST['id_especialidad'];
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $email = $conn->real_escape_string($_POST['email']);
    $fecha_ingreso = $conn->real_escape_string($_POST['fecha_ingreso']);

    $sql = "INSERT INTO medico (nombre, apellido, dni, id_especialidad, telefono, email, fecha_ingreso) 
            VALUES ('$nombre','$apellido','$dni',$id_especialidad,'$telefono','$email','$fecha_ingreso')";
    $conn->query($sql);
    header("Location: medicos.php");
    exit();
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $conn->query("DELETE FROM medico WHERE id_medico=$id");
    header("Location: medicos.php");
    exit();
}

// MODIFICAR
if (isset($_POST['modificar'])) {
    $id = (int)$_POST['id_medico'];
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $apellido = $conn->real_escape_string($_POST['apellido']);
    $dni = $conn->real_escape_string($_POST['dni']);
    $id_especialidad = (int)$_POST['id_especialidad'];
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $email = $conn->real_escape_string($_POST['email']);
    $fecha_ingreso = $conn->real_escape_string($_POST['fecha_ingreso']);

    $conn->query("UPDATE medico SET nombre='$nombre', apellido='$apellido', dni='$dni', id_especialidad=$id_especialidad, telefono='$telefono', email='$email', fecha_ingreso='$fecha_ingreso' WHERE id_medico=$id");
    header("Location: medicos.php");
    exit();
}

// Datos para listar
$result = $conn->query("SELECT m.*, e.nombre as especialidad_nombre FROM medico m LEFT JOIN especialidades e ON m.id_especialidad = e.id_especialidad ORDER BY m.id_medico DESC");
$especialidades = $conn->query("SELECT * FROM especialidades ORDER BY nombre");
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Médicos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Médicos</h2>

<form method="post" class="row g-2 mb-3">
    <div class="col-md-3"><input class="form-control" name="nombre" placeholder="Nombre" required></div>
    <div class="col-md-3"><input class="form-control" name="apellido" placeholder="Apellido" required></div>
    <div class="col-md-2"><input class="form-control" name="dni" placeholder="DNI"></div>
    <div class="col-md-2">
        <select name="id_especialidad" class="form-control" required>
            <option value="">Especialidad</option>
            <?php while($e = $especialidades->fetch_assoc()) {
                echo "<option value='{$e['id_especialidad']}'>".htmlspecialchars($e['nombre'])."</option>";
            } ?>
        </select>
    </div>
    <div class="col-md-2"><input class="form-control" name="telefono" placeholder="Teléfono"></div>
    <div class="col-md-3"><input class="form-control" name="email" placeholder="Email" type="email"></div>
    <div class="col-md-2"><input class="form-control" name="fecha_ingreso" type="date" placeholder="Fecha ingreso"></div>
    <div class="col-md-1"><button class="btn btn-success" name="agregar">Agregar</button></div>
</form>

<table class="table table-bordered">
<thead><tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>DNI</th><th>Especialidad</th><th>Tel</th><th>Email</th><th>Fecha ingreso</th><th>Acciones</th></tr></thead>
<tbody>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id_medico'] ?></td>
    <td><?= htmlspecialchars($row['nombre']) ?></td>
    <td><?= htmlspecialchars($row['apellido']) ?></td>
    <td><?= htmlspecialchars($row['dni']) ?></td>
    <td><?= htmlspecialchars($row['e_nombre']) ?></td>
    <td><?= htmlspecialchars($row['telefono']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['fecha_ingreso']) ?></td>
    <td>
        <a href="?eliminar=<?= $row['id_medico'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Eliminar?')">Eliminar</a>

        <form method="post" class="mt-2">
            <input type="hidden" name="id_medico" value="<?= $row['id_medico'] ?>">
            <input name="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" required style="width:100px" class="form-control d-inline-block">
            <input name="apellido" value="<?= htmlspecialchars($row['apellido']) ?>" required style="width:110px" class="form-control d-inline-block ms-1">
            <input name="dni" value="<?= htmlspecialchars($row['dni']) ?>" style="width:90px" class="form-control d-inline-block ms-1">
            <select name="id_especialidad" class="form-control d-inline-block ms-1" style="width:140px">
                <?php
                $esps = $conn->query("SELECT * FROM especialidades ORDER BY nombre");
                while($e2 = $esps->fetch_assoc()){
                    $sel = ($e2['id_especialidad']==$row['id_especialidad']) ? "selected" : "";
                    echo "<option value='{$e2['id_especialidad']}' $sel>".htmlspecialchars($e2['nombre'])."</option>";
                }
                ?>
            </select>
            <input name="telefono" value="<?= htmlspecialchars($row['telefono']) ?>" style="width:100px" class="form-control d-inline-block ms-1">
            <input name="email" value="<?= htmlspecialchars($row['email']) ?>" style="width:140px" class="form-control d-inline-block ms-1">
            <input name="fecha_ingreso" value="<?= htmlspecialchars($row['fecha_ingreso']) ?>" type="date" class="form-control d-inline-block ms-1" style="width:130px">
            <button name="modificar" class="btn btn-warning btn-sm ms-1">Guardar</button>
        </form>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</body>
</html>
