<?php
include 'conexion.php';

// --- AGREGAR USUARIO ---
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    $mail = $_POST['mail'] ?? '';
    $rol = $_POST['rol'] ?? '';

    $stmt = $conn->prepare("INSERT INTO usuario (nombre, contraseña, mail, rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $contrasena, $mail, $rol);
    $stmt->execute();
    $stmt->close();

    header("Location: usuarios.php");
    exit;
}

// --- ELIMINAR USUARIO ---
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM usuario WHERE id_usuario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: usuarios.php");
    exit;
}

// --- MODIFICAR USUARIO ---
if (isset($_POST['modificar'])) {
    $id = intval($_POST['id_usuario']);
    $nombre = $_POST['nombre'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    $mail = $_POST['mail'] ?? '';
    $rol = $_POST['rol'] ?? '';

    $stmt = $conn->prepare("UPDATE usuario SET nombre = ?, contraseña = ?, mail = ?, rol = ? WHERE id_usuario = ?");
    $stmt->bind_param("ssssi", $nombre, $contrasena, $mail, $rol, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: usuarios.php");
    exit;
}

// Consulta usuarios
$sql = "SELECT * FROM usuario";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Usuarios</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #ddd; }
        form { margin: 20px auto; width: 80%; display: flex; gap: 10px; flex-wrap: wrap; }
        input[type="text"], input[type="email"], input[type="password"] { padding: 5px; width: 200px; }
        input[type="submit"] { padding: 5px 10px; cursor: pointer; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Gestión de Usuarios</h2>

    <!-- Formulario para agregar usuario -->
    <form method="post">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <input type="email" name="mail" placeholder="Email" required>
        <input type="text" name="rol" placeholder="Rol" required>
        <input type="submit" name="agregar" value="Agregar Usuario">
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
         
            <th>Acciones</th>
        </tr>
        <?php if ($resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($fila['id_usuario'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($fila['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($fila['mail'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    
                    <td>
                        <!-- Eliminar -->
                        <a href="usuarios.php?eliminar=<?php echo $fila['id_usuario']; ?>" onclick="return confirm('¿Eliminar este usuario?');">Eliminar</a>
                        
                        <!-- Modificar -->
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="id_usuario" value="<?php echo $fila['id_usuario']; ?>">
                            <input type="text" name="nombre" value="<?php echo htmlspecialchars($fila['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                            <input type="password" name="contrasena" placeholder="Nueva Contraseña">
                            <input type="email" name="mail" value="<?php echo htmlspecialchars($fila['mail'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                            
                            <input type="submit" name="modificar" value="Modificar">
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align:center;">No hay usuarios registrados</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
