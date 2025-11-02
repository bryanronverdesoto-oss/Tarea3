<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION["usuario"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Usuario</title>
  <style>
    body { font-family: Arial; background-color: #f0f4ff; padding: 30px; text-align: center; }
    .panel { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); display:inline-block; }
    a { text-decoration: none; color: #2b7cff; display:inline-block; margin-top: 10px; }
    button { padding: 8px 15px; background:#2b7cff; border:none; color:white; border-radius:6px; cursor:pointer; }
  </style>
</head>
<body>

<div class="panel">
  <h2>👋 Bienvenido, <?php echo htmlspecialchars($usuario); ?>!</h2>
  <p>Has iniciado sesión correctamente.</p>

  <form action="logout.php" method="post">
    <button type="submit">Cerrar Sesión</button>
  </form>

  <a href="../index.php">⬅ Volver al menú</a>
</div>

</body>
</html>
