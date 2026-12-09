<?php
session_start();
require_once 'Conexion.php';

$conexion = new Conexion();
$pdo = $conexion->conectar();
$peliculas = $pdo->query("SELECT * FROM peliculas ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clapperboard - Landing Page</title>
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
        
        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'editor'): ?>
          <li><a href="agregar_pelicula.php" style="color: #38a169;">+ Agregar Película</a></li>
        <?php endif; ?>

        <?php if (isset($_SESSION['usuario_id'])): ?>
          <li style="color: #ffc107; font-weight: bold;">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></li>
          <li><a href="logout.php" class="nav-btn">Cerrar Sesión</a></li>
        <?php else: ?>
          <li><a href="login.html">Iniciar Sesión</a></li>
          <li><a href="registro.html" class="nav-btn">Registrarse</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <main class="main-content">
    <section class="hero">
      <div class="hero-text">
        <h2>Tu plataforma para reseñar y calificar el cine</h2>
        <p>Descubre nuevas películas, califícalas y comparte tu opinión.</p>
        
        <div style="display: flex; flex-direction: column; gap: 12px; max-width: 720px; margin: 22px auto 0 auto;">
          <!-- Botón Principal -->
          <a href="calificar.php" class="btn-primary" style="width: 100%; box-sizing: border-box;">Calificar Películas Ahora</a>
          
          <!-- Botones Secundarios en fila (armonizados con el tema oscuro) -->
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="aleatoria.php" class="btn-primary" style="flex: 1; min-width: 240px; box-sizing: border-box; background: #1e2a4a; border: 1px solid #35477d; color: #f1f5f9;">
               Descubrir Película Aleatoria
            </a>
            <a href="mi_coleccion.php" class="btn-primary" style="flex: 1; min-width: 240px; box-sizing: border-box; background: #1e2a4a; border: 1px solid #35477d; color: #f1f5f9;">
               Mi Colección
            </a>
          </div>
        </div>
      </div>
    </section>

    <section id="cartelera" class="cartelera">
      <h3>Películas en Tendencia</h3>
      
      <div class="grid-peliculas">
        <?php foreach ($peliculas as $peli): ?>
          <?php
            $srcImagen = (strpos($peli['imagen'], 'http') === 0)
                ? $peli['imagen']
                : 'img/' . $peli['imagen'];
          ?>
          <article class="card-pelicula" onclick="location.href='calificar.php?pelicula=<?= urlencode($peli['titulo']) ?>'">
            <img src="<?= htmlspecialchars($srcImagen) ?>" alt="<?= htmlspecialchars($peli['titulo']) ?>" class="poster-img">
            <h4><?= htmlspecialchars($peli['titulo']) ?></h4>
            <p><?= htmlspecialchars($peli['genero']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer class="footer">
    <p>© 2026 Clapperboard</p>
  </footer>

  <script src="app.js"></script>
</body>
</html>
