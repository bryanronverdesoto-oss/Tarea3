<?php
session_start(); // Permite guardar datos mientras juegas

$min = 1;
$max = 20;

// Si no existe número secreto en la sesión, lo creamos
if (!isset($_SESSION['numero_secreto'])) {
    $_SESSION['numero_secreto'] = rand($min, $max);
    $_SESSION['intentos'] = 0;
}

// Variable para guardar el mensaje
$mensaje = "";

// Si el usuario hace un intento
if (isset($_POST['adivinar'])) {
    $intento = (int) $_POST['adivinar'];
    $_SESSION['intentos']++;

    if ($intento === $_SESSION['numero_secreto']) {
        $mensaje = "🎉 ¡Correcto! El número era {$_SESSION['numero_secreto']} en {$_SESSION['intentos']} intentos.";
    } elseif ($intento < $_SESSION['numero_secreto']) {
        $mensaje = "🔻 El número secreto es mayor.";
    } else {
        $mensaje = "🔺 El número secreto es menor.";
    }
}

// Si el usuario presiona "Reiniciar"
if (isset($_POST['reiniciar'])) {
    $_SESSION['numero_secreto'] = rand($min, $max);
    $_SESSION['intentos'] = 0;
    $mensaje = "🔄 Juego reiniciado. ¡Buena suerte!";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 4 - Juego de Adivinanzas</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f4ff;
      padding: 20px;
    }
    .contenedor {
      max-width: 600px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    input {
      padding: 8px;
      width: 80px;
      font-size: 16px;
      margin-top: 10px;
    }
    button {
      padding: 8px 15px;
      border: none;
      background: #2b7cff;
      color: white;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover {
      background: #1d5fd6;
    }
    .mensaje {
      font-weight: bold;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="contenedor">
  <h1>🎯 Juego de Adivinanzas</h1>
  <p>Adivina un número entre <strong><?php echo $min; ?></strong> y <strong><?php echo $max; ?></strong>.</p>

  <?php if ($mensaje): ?>
    <p class="mensaje"><?php echo $mensaje; ?></p>
  <?php endif; ?>

  <form method="post">
    <input type="number" name="adivinar" min="<?php echo $min; ?>" max="<?php echo $max; ?>" required>
    <br>
    <button type="submit">Probar</button>
    <button type="submit" name="reiniciar">Reiniciar</button>
  </form>

  <p>Intentos: <?php echo $_SESSION['intentos']; ?></p>

  <a href="../index.php" style="display:inline-block;margin-top:20px;text-decoration:none;color:#2b7cff;">⬅ Volver al menú</a>
</div>

</body>
</html>
