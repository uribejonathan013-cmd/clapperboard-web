<?php
require_once 'verificar_sesion.php';
require_once 'Conexion.php';

$conexion = new Conexion();
$pdo = $conexion->conectar();
$usuarioActualId = $_SESSION['usuario_id'];

// 1. Si el usuario envió una reseña desde este modo aleatorio, guardarla primero
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pelicula     = trim(strip_tags($_POST['pelicula'] ?? ''));
    $calificacion = filter_input(INPUT_POST, 'calificacion', FILTER_VALIDATE_FLOAT);
    $descripcion  = trim(strip_tags($_POST['descripcion'] ?? ''));

    if (!empty($pelicula) && $calificacion !== false && $calificacion >= 0.5 && $calificacion <= 5 && !empty($descripcion)) {
        $stmt = $pdo->prepare("INSERT INTO resenas (usuario_id, usuario_nombre, pelicula, calificacion, descripcion) 
                               VALUES (:usuario_id, :usuario_nombre, :pelicula, :calificacion, :descripcion)");
        $stmt->execute([
            ':usuario_id'     => $usuarioActualId,
            ':usuario_nombre' => $_SESSION['nombre'],
            ':pelicula'       => $pelicula,
            ':calificacion'   => $calificacion,
            ':descripcion'    => $descripcion
        ]);

        // Redirigir con mensaje de éxito para cargar la siguiente aleatoria
        header("Location: aleatoria.php?msg=guardado");
        exit;
    }
}

// 2. Consultar catálogo y reseñas del usuario por separado
$todasPeliculas = $pdo->query("SELECT * FROM peliculas ORDER BY id ASC")->fetchAll();

$stmtCalificadas = $pdo->prepare("SELECT DISTINCT pelicula FROM resenas WHERE usuario_id = :usuario_id");
$stmtCalificadas->execute([':usuario_id' => $usuarioActualId]);
$titulosCalificados = array_map('mb_strtolower', $stmtCalificadas->fetchAll(PDO::FETCH_COLUMN));

// Filtrar las películas que este usuario AÚN NO ha calificado
$pendientes = array_values(array_filter($todasPeliculas, function ($p) use ($titulosCalificados) {
    return !in_array(mb_strtolower($p['titulo']), $titulosCalificados);
}));

// Control de películas saltadas en esta sesión ("No la he visto")
if (!isset($_SESSION['peliculas_saltadas'])) {
    $_SESSION['peliculas_saltadas'] = [];
}

// Si presiona "Reiniciar saltadas"
if (isset($_GET['reiniciar'])) {
    $_SESSION['peliculas_saltadas'] = [];
    header("Location: aleatoria.php");
    exit;
}

// Si presiona "No la he visto / Pasar"
if (isset($_GET['saltar'])) {
    $idSaltar = (int)$_GET['saltar'];
    if (!in_array($idSaltar, $_SESSION['peliculas_saltadas'])) {
        $_SESSION['peliculas_saltadas'][] = $idSaltar;
    }
    header("Location: aleatoria.php");
    exit;
}

// Filtrar las que no han sido saltadas todavía en esta ronda
$disponibles = array_values(array_filter($pendientes, function ($p) {
    return !in_array((int)$p['id'], $_SESSION['peliculas_saltadas']);
}));

// Seleccionar una película aleatoria de las disponibles
$peliculaActual = null;
if (count($disponibles) > 0) {
    $indiceAleatorio = array_rand($disponibles);
    $peliculaActual  = $disponibles[$indiceAleatorio];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clapperboard - Película Aleatoria</title>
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

  <main class="main-registro">
    <div class="contenedor-formulario" style="max-width: 600px;">
      <h2> Descubrir y Calificar</h2>

      <?php if (isset($_GET['msg']) && $_GET['msg'] === 'guardado'): ?>
        <div class="alerta-crud"> ¡Reseña publicada! Aquí tienes otra película para calificar:</div>
      <?php endif; ?>

      <?php if ($peliculaActual): ?>
        <p style="text-align: center; color: #aaa; font-size: 0.9rem; margin-bottom: 15px;">
          Películas restantes por revisar: <strong style="color: #ffc107;"><?= count($disponibles) ?></strong>
        </p>

        <!-- TARJETA DE LA PELÍCULA ALEATORIA -->
        <div style="text-align: center; background: #1a1a2e; padding: 20px; border-radius: 10px; border: 1px solid #0f3460; margin-bottom: 20px;">
          <img src="img/<?= htmlspecialchars($peliculaActual['imagen']) ?>" 
               alt="<?= htmlspecialchars($peliculaActual['titulo']) ?>" 
               style="width: 180px; height: 265px; object-fit: cover; border-radius: 8px; box-shadow: 0 6px 18px rgba(0,0,0,0.6); margin-bottom: 12px;">
          <h3 style="border: none; padding: 0; margin-bottom: 5px; font-size: 1.4rem; color: #ffffff;">
            <?= htmlspecialchars($peliculaActual['titulo']) ?>
          </h3>
          <p style="color: #ffc107; font-size: 0.95rem; font-weight: bold;">
            <?= htmlspecialchars($peliculaActual['genero']) ?>
          </p>
        </div>

        <!-- FORMULARIO PARA CALIFICAR O SALTAR -->
        <form action="aleatoria.php" method="POST">
          <input type="hidden" name="pelicula" value="<?= htmlspecialchars($peliculaActual['titulo']) ?>">

          <div class="grupo-input">
            <label for="input-estrellas">Tu calificación:</label>
            <div style="display: flex; align-items: center; gap: 15px; margin-top: 5px;">
              <input type="range" id="input-estrellas" name="calificacion" min="0.5" max="5" step="0.5" value="5" style="flex: 1; accent-color: #e94560; cursor: pointer;">
              <span id="valor-estrellas" style="font-weight: bold; color: #ffc107; font-size: 1.1rem; min-width: 90px;">⭐ 5.0 / 5</span>
            </div>
          </div>

          <div class="grupo-input">
            <label for="descripcion">Tu reseña / opinión:</label>
            <textarea id="descripcion" name="descripcion" rows="3" required placeholder="¿Qué te pareció esta película?" class="input-textarea"></textarea>
          </div>

          <div style="display: flex; gap: 12px; margin-top: 15px; flex-wrap: wrap;">
            <button type="submit" class="btn-primary" style="flex: 2; min-width: 200px;"> Publicar y Siguiente</button>
            <a href="aleatoria.php?saltar=<?= (int)$peliculaActual['id'] ?>" 
               class="btn-primary" 
               style="flex: 1; min-width: 160px; background: #0f3460; border: 1px solid #38a169; text-align: center; text-decoration: none; display: flex; align-items: center; justify-content: center;">
               ⏭ No la he visto
            </a>
          </div>
        </form>

        <a href="./index.php" class="link-volver">← Volver al inicio</a>

      <?php else: ?>
        <!-- CUANDO YA SE TERMINARON TODAS LAS PELÍCULAS -->
        <div style="text-align: center; padding: 30px 15px; background: #1a1a2e; border-radius: 10px; border: 1px solid #0f3460;">
          <div style="font-size: 3rem; margin-bottom: 10px;"></div>
          <h3 style="border: none; padding: 0; margin-bottom: 10px; color: #38a169;">¡Has terminado todas las películas!</h3>
          <p style="color: #ccc; margin-bottom: 20px;">
            Ya calificaste o revisaste todas las películas disponibles en el catálogo por ahora.
          </p>

          <div style="display: flex; flex-direction: column; gap: 10px; max-width: 300px; margin: 0 auto;">
            <?php if (count($pendientes) > 0): ?>
              <a href="aleatoria.php?reiniciar=1" class="btn-primary" style="background: #0f3460; border: 1px solid #ffc107; text-decoration: none;">
                 Volver a ver las que salté (<?= count($pendientes) ?>)
              </a>
            <?php endif; ?>
            <a href="./index.php" class="link-volver">← Volver al inicio</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="footer">
    <p>© 2026 Clapperboard</p>
  </footer>

  <script src="app.js?v=4"></script>
</body>
</html>