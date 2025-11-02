<?php
// ======================================
// EJERCICIO 5 - Galería de Imágenes en PHP
// ======================================

// Carpeta donde están las imágenes
$directorio = "images";

// Creamos un arreglo vacío
$imagenes = [];

// Comprobamos que la carpeta existe
if (is_dir($directorio)) {
  // Escaneamos los archivos dentro
  $archivos = scandir($directorio);

  // Recorremos los resultados y filtramos solo imágenes
  foreach ($archivos as $archivo) {
    $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
    if (in_array($ext, ["jpg", "jpeg", "png", "gif"])) {
      $imagenes[] = "$directorio/$archivo";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 5 - Galería de Imágenes</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6fb;
      padding: 20px;
    }
    h1 { text-align: center; }
    .galeria {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }
    .imagen {
      background: white;
      border-radius: 10px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      overflow: hidden;
      text-align: center;
      transition: transform 0.3s;
    }
    .imagen:hover { transform: scale(1.03); }
    .imagen img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-bottom: 1px solid #ccc;
    }
    .imagen p {
      margin: 10px 0;
      font-weight: bold;
      color: #333;
    }
    a.volver {
      display: inline-block;
      margin-top: 20px;
      text-decoration: none;
      background: #2b7cff;
      color: white;
      padding: 8px 12px;
      border-radius: 6px;
    }
  </style>
</head>
<body>

  <h1>🖼️ Galería de Imágenes</h1>
  <p style="text-align:center;">Las imágenes se cargan automáticamente desde la carpeta <code>images/</code>.</p>

  <?php if (empty($imagenes)): ?>
    <p style="color:red; text-align:center;">⚠️ No hay imágenes en la carpeta.</p>
  <?php else: ?>
    <div class="galeria">
      <?php foreach ($imagenes as $img): ?>
        <div class="imagen">
          <img src="<?php echo htmlspecialchars($img); ?>" alt="Imagen">
          <p><?php echo htmlspecialchars(basename($img)); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div style="text-align:center;">
    <a href="../index.php" class="volver">⬅ Volver al menú</a>
  </div>

</body>
</html>
