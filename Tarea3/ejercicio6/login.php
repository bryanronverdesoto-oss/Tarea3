<?php
session_start();

$usuarios = [
    "bryan" => "12345",
    "alumno1" => "clave123",
    "admin" => "admin2025"
];

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $clave = $_POST["clave"];

    if (isset($usuarios[$usuario]) && $usuarios[$usuario] === $clave) {
        $_SESSION["usuario"] = $usuario;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "❌ Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 6 - Login</title>
  <style>
    body { font-family: Arial; background-color: #f4f6fb; padding: 40px; }
    .login { max-width: 400px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
    input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px; }
    button { width: 100%; padding: 10px; background: #2b7cff; border: none; color: white; border-radius: 6px; cursor: pointer; }
    button:hover { background: #1d5fd6; }
    p.error { color: red; text-align: center; }
  </style>
</head>
<body>

<div class="login">
  <h2>🔐 Iniciar Sesión</h2>

  <?php if ($error): ?>
    <p class="error"><?php echo $error; ?></p>
  <?php endif; ?>

  <form method="post">
    <label>Usuario:</label>
    <input type="text" name="usuario" required>

    <label>Contraseña:</label>
    <input type="password" name="clave" required>

    <button type="submit">Entrar</button>
  </form>

  <p style="margin-top:15px;text-align:center;font-size:14px;">
    Usuarios válidos:<br>
    <b>bryan / 12345</b><br>
    <b>alumno1 / clave123</b>
  </p>

  <a href="../index.php" style="display:block;text-align:center;margin-top:10px;">⬅ Volver al menú</a>
</div>

</body>
</html>
