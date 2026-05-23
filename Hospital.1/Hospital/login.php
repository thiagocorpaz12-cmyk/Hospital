<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión | Hospitalito</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex items-center justify-center font-sans">
  <div class="bg-white/90 rounded-2xl shadow-2xl p-8 w-full max-w-md">
    <div class="flex flex-col items-center mb-6">
      <span class="text-5xl animate-pulse mb-2">🏥</span>
      <h1 class="text-2xl font-bold text-blue-700 mb-1">Iniciar sesión</h1>
      <p class="text-gray-600 text-center">Accedé a tu cuenta para gestionar turnos y resultados.</p>
    </div>
    <form method="POST" action="login.php" class="space-y-5">
      <div>
        <label for="usuario" class="block text-blue-700 font-semibold mb-1">Usuario</label>
        <input type="text" id="usuario" name="usuario" required class="w-full px-4 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label for="password" class="block text-blue-700 font-semibold mb-1">Contraseña</label>
        <input type="password" id="password" name="password" required class="w-full px-4 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg shadow-md transition duration-200 flex items-center justify-center gap-2">
        <i class='bx bx-log-in'></i>Ingresar
      </button>
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      session_start();
      $usuario = $_POST['usuario'];
      $password = $_POST['password'];
      // Acceso especial para admin
      if ($usuario === 'admin' && $password === '1234') {
        $_SESSION['usuario'] = 'admin';
        header('Location: admin.php');
        exit();
      }
      require 'conexion.php';
      $usuario = $conn->real_escape_string($usuario);
      $sql = "SELECT contraseña FROM usuario WHERE nombre = '$usuario'";
      $result = $conn->query($sql);
      if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['contraseña'])) {
          $_SESSION['usuario'] = $usuario;
          $conn->close();
          header('Location: inicio.php');
          exit();
        } else {
          echo '<div class="mt-4 text-red-600 font-semibold">Contraseña incorrecta.</div>';
        }
      } else {
        echo '<div class="mt-4 text-red-600 font-semibold">Usuario no encontrado.</div>';
      }
      $conn->close();
    }
    ?>
    <div class="mt-6 text-center">
      <span class="text-gray-700">¿No tenés cuenta?</span>
      <a href="registrar.php" class="ml-2 inline-block bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded-lg shadow transition duration-200">
        <i class='bx bx-user-plus'></i> Registrate
      </a>
    </div>
  </div>
</body>
</html>
