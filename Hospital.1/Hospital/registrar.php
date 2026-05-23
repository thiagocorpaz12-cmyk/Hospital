<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrarse | Hospitalito</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex items-center justify-center font-sans">
  <div class="bg-white/90 rounded-2xl shadow-2xl p-8 w-full max-w-md">
    <div class="flex flex-col items-center mb-6">
      <span class="text-5xl animate-pulse mb-2">🏥</span>
      <h1 class="text-2xl font-bold text-blue-700 mb-1">Registrarse</h1>
      <p class="text-gray-600 text-center">Creá tu cuenta para acceder a todos los servicios del hospital.</p>
    </div>
    <form method="POST" action="registrar.php" class="space-y-5">
      <div>
        <label for="usuario" class="block text-blue-700 font-semibold mb-1">Usuario</label>
        <input type="text" id="usuario" name="usuario" required class="w-full px-4 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label for="email" class="block text-blue-700 font-semibold mb-1">Email</label>
        <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label for="password" class="block text-blue-700 font-semibold mb-1">Contraseña</label>
        <input type="password" id="password" name="password" required class="w-full px-4 py-2 border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 rounded-lg shadow-md transition duration-200 flex items-center justify-center gap-2">
        <i class='bx bx-user-plus'></i>Registrarme
      </button>
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      require 'conexion.php';
      $usuario = $conn->real_escape_string($_POST['usuario']);
      $email = $conn->real_escape_string($_POST['email']);
      $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $sql = "INSERT INTO usuario (nombre, mail, contraseña) VALUES ('$usuario', '$email', '$password')";
      if ($conn->query($sql) === TRUE) {
        echo '<div class="mt-4 text-green-600 font-semibold">¡Registro exitoso! <a href="login.php" class="underline text-blue-700">Iniciar sesión</a></div>';
      } else {
        echo '<div class="mt-4 text-red-600 font-semibold">Error al registrar: ' . $conn->error . '</div>';
      }
      $conn->close();
    }
    ?>
    <div class="mt-6 text-center">
      <span class="text-gray-700">¿Ya tenés cuenta?</span>
      <a href="login.php" class="ml-2 inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition duration-200">
        <i class='bx bx-log-in'></i> Iniciar sesión
      </a>
    </div>
  </div>
</body>
</html>
