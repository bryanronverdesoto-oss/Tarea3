<?php
// =========================================
// EJERCICIO 3 - Contador de visitas en PHP
// =========================================

// Nombre del archivo donde guardaremos el número de visitas
$archivo = "visitas.txt";

// Si el archivo NO existe, lo creamos con valor inicial 0
if (!file_exists($archivo)) {
    file_put_contents($archivo, "0");
}

// Leemos el valor actual
$contador = (int) file_get_contents($archivo);

// Aumentamos en 1 cada vez que alguien entra
$contador++;

// Guardamos el nuevo valor
file_put_contents($archivo, $contador);

// Guardamos el número en una variable global (como pide la tarea)
$GLOBALS['contador_visitas'] = $contador;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 3 - Contador de Visitas</title>
</head>
<body style="font-family: Arial; padding: 20px; background-color: #f8f9fa;">
  <h1>Ejercicio 3 - Contador de Visitas</h1>

  <p>Esta página ha sido visitada:</p>
  <h2 style="color:blue;">
    <?php echo $GLOBALS['contador_visitas']; ?> veces
  </h2>

  <p>El número de visitas se guarda en un archivo llamado <strong>visitas.txt</strong>.</p>

  <a href="../index.php">⬅ Volver al menú principal</a>
</body>
</html>
