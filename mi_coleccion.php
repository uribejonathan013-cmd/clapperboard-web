<?php
require_once 'verificar_sesion.php';
require_once 'Conexion.php';

$conexion = new Conexion();
$pdo = $conexion->conectar();
$usuarioActualId = $_SESSION['usuario_id'];

// Consultar catálogo completo para mapear el póster de cada título
$todasPeliculas = $pdo->query("SELECT titulo, genero, imagen FROM peliculas")->fetchAll();
$mapaPeliculas = [];
foreach ($todasPeliculas as $p) {
    $mapaPeliculas[mb_strtolower($p['titulo'])] = $p;
}

// Consultar todas las reseñas hechas por el usuario conectado
$stmtResenas = $pdo->prepare("SELECT * FROM resenas WHERE usuario_id = :usuario_id ORDER BY id DESC");
$stmtResenas->execute([':usuario_id' => $usuarioActualId]);
$misResenas = $stmtResenas->fetchAll();

// Unir cada reseña con su póster y género correspondiente
$coleccion = [];
foreach ($misResenas as $resena) {
    $clave = mb_strtolower($resena['pelicula']);
    $infoPeli = $mapaPeliculas[$clave] ?? null;

    $coleccion[] = [
        'titulo'       => $resena['pelicula'],
        'genero'       => $infoPeli['genero'] ?? 'Película',
        'imagen'       => $infoPeli['imagen'] ?? 'default.jpg',
        'calificacion' => (float)$resena['calificacion'],
        'descripcion'  => $resena['descripcion'],
        'fecha'        => $resena['fecha_creacion']
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clapperboard - Mi Colección</title>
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

        <li style="color: #ffc107; font-weight: bold;">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></li>
        <li><a href="logout.php" class="nav-btn">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="cartelera">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px;">
      <h3 style="margin-bottom: 0;"> Mi Colección (<?= count($coleccion) ?> calificadas)</h3>
      <a href="./index.php" class="link-volver" style="margin: 0;">← Volver al inicio</a>
    </div>

    <?php if (count($coleccion) > 0): ?>
      <div class="grid-peliculas">
        <?php foreach ($coleccion as $item): ?>
          <article class="card-pelicula" onclick="location.href='calificar.php?pelicula=<?= urlencode($item['titulo']) ?>'">
            <img src="img/<?= htmlspecialchars($item['imagen']) ?>" alt="<?= htmlspecialchars($item['titulo']) ?>" class="poster-img">
            <h4><?= htmlspecialchars($item['titulo']) ?></h4>
            <p style="color: #ffc107; font-weight: bold; font-size: 1rem; margin-top: 6px;">
              ⭐ <?= number_format($item['calificacion'], 1) ?> / 5
            </p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="contenedor-formulario" style="max-width: 520px; margin: 40px auto; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 10px;">🍿</div>
        <h3 style="border: none; padding: 0; margin-bottom: 10px;">Aún no tienes películas en tu colección</h3>
        <p style="color: #aaa; margin-bottom: 20px;">
          Califica películas desde la cartelera o descubre títulos aleatorios para ir llenando tu galería personal.
        </p>
        <div style="display: flex; flex-direction: column; gap: 10px;">
          <a href="aleatoria.php" class="btn-primary" style="text-decoration: none;">🎲 Descubrir Película Aleatoria</a>
          <a href="calificar.php" class="btn-primary" style="background: #0f3460; text-decoration: none;">Ir a Calificar</a>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <footer class="footer">
    <p>© 2026 Clapperboard</p>
  </footer>

  <script src="app.js?v=4"></script>
</body>
</html>