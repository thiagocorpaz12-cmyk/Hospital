<?php
include("conexion.php");

// AGREGAR
if (isset($_POST['agregar'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $conn->query("INSERT INTO especialidades (nombre) VALUES ('$nombre')");
    header("Location: especialidades.php");
    exit();
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $conn->query("DELETE FROM especialidades WHERE id_especialidad=$id");
    header("Location: especialidades.php");
    exit();
}

// MODIFICAR
if (isset($_POST['modificar'])) {
    $id = (int)$_POST['id_especialidad'];
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $conn->query("UPDATE especialidades SET nombre='$nombre' WHERE id_especialidad=$id");
    header("Location: especialidades.php");
    exit();
}

$result = $conn->query("SELECT * FROM especialidades ORDER BY id_especialidad DESC");
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Especialidades</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Especialidades</h2>

<form method="post" class="row g-2 mb-3">
    <div class="col-md-8"><input class="form-control" name="nombre" placeholder="Nombre especialidad" required></div>
    <div class="col-md-4"><button class="btn btn-success" name="agregar">Agregar</button></div>
</form>

<table class="table table-bordered">
<thead><tr><th>ID</th><th>Nombre</th><th>Acciones</th></tr></thead>
<tbody>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id_especialidad'] ?></td>
    <td><?= htmlspecialchars($row['nombre']) ?></td>
    <td>
        <a href="?eliminar=<?= $row['id_especialidad'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Eliminar?')">Eliminar</a>

        <form method="post" style="display:inline-block" class="ms-2">
            <input type="hidden" name="id_especialidad" value="<?= $row['id_especialidad'] ?>">
            <input name="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" required class="form-control d-inline-block" style="width:220px">
            <button name="modificar" class="btn btn-warning btn-sm ms-1">Guardar</button>
        </form>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</body>
</html>
