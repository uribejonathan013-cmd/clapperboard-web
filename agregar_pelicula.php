<?php
require_once 'verificar_sesion.php';

// Seguridad por Rol: Solo el rol 'editor' puede entrar aquí
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'editor') {
    header("Location: index.php?error=acceso_no_autorizado");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clapperboard - Panel de Editor</title>
  <link rel="stylesheet" href="estilos.css?v=2">
</head>
<body>

  <header class="header">
    <div class="logo">
      <h1>Clapperboard</h1>
    </div>
    <nav class="nav">
      <ul>
        <li><a href="./index.php">Inicio</a></li>
        <li><a href="calificar.php">Calificar</a></li>
        <li><a href="agregar_pelicula.php" style="color: #38a169;">+ Agregar Película</a></li>
        <li style="color: #ffc107; font-weight: bold;">Editor: <?= htmlspecialchars($_SESSION['nombre']) ?></li>
        <li><a href="logout.php" class="nav-btn">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="main-registro">
    <div class="contenedor-formulario">
      <h2>Agregar Nueva Película</h2>

      <?php if (isset($_GET['msg']) && $_GET['msg'] === 'ok'): ?>
        <div class="alerta-crud">🎬 ¡Película agregada correctamente a la cartelera!</div>
      <?php endif; ?>

      <!-- enctype="multipart/form-data" es obligatorio para subir imágenes -->
      <form action="guardar_pelicula.php" method="POST" enctype="multipart/form-data">
        <div class="grupo-input">
          <label for="titulo">Nombre de la película:</label>
          <input type="text" id="titulo" name="titulo" required placeholder="Ej. Interstellar">
        </div>

        <div class="grupo-input">
          <label for="genero">Género:</label>
          <input type="text" id="genero" name="genero" required placeholder="Ej. Ciencia Ficción / Drama">
        </div>

        <div class="grupo-input">
          <label for="imagen">Póster de la película (JPG, PNG, WEBP):</label>
          <input type="file" id="imagen" name="imagen" accept="image/jpeg, image/png, image/webp" required style="color: #fff; padding: 8px 0;">
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 10px;">Guardar Película</button>
        <a href="./index.php" class="link-volver">← Volver al inicio</a>
      </form>
    </div>
  </main>

  <footer class="footer">
    <p>© 2026 Clapperboard</p>
  </footer>

</body>
</html>