<?php
require_once 'verificar_sesion.php';
require_once 'Conexion.php';

$conexion = new Conexion();
$pdo = $conexion->conectar();
$usuarioActualId = $_SESSION['usuario_id'];

// Si se envió el formulario de actualización (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $pelicula     = trim(strip_tags($_POST['pelicula'] ?? ''));
    $calificacion = filter_input(INPUT_POST, 'calificacion', FILTER_VALIDATE_FLOAT);
    $descripcion  = trim(strip_tags($_POST['descripcion'] ?? ''));

    if (!$id || empty($pelicula) || $calificacion === false || $calificacion < 0.5 || $calificacion > 5 || empty($descripcion)) {
        die("<script>alert('Datos inválidos.'); window.history.back();</script>");
    }

    // Solo actualiza si la reseña pertenece al usuario logueado
    $stmt = $pdo->prepare("UPDATE resenas SET calificacion = :calificacion, descripcion = :descripcion WHERE id = :id AND usuario_id = :usuario_id");
    $stmt->execute([
        ':calificacion' => $calificacion,
        ':descripcion'  => $descripcion,
        ':id'           => $id,
        ':usuario_id'   => $usuarioActualId
    ]);

    header("Location: calificar.php?pelicula=" . urlencode($pelicula) . "&msg=actualizado");
    exit;
}

// Si se abre por GET para cargar datos en el formulario
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: calificar.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM resenas WHERE id = :id AND usuario_id = :usuario_id");
$stmt->execute([
    ':id'         => $id,
    ':usuario_id' => $usuarioActualId
]);
$resena = $stmt->fetch();

if (!$resena) {
    die("<script>alert('Acceso denegado: No puedes editar la reseña de otro usuario.'); window.location.href='calificar.php';</script>");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clapperboard - Editar Reseña</title>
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
        <li style="color: #ffc107; font-weight: bold;">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></li>
        <li><a href="logout.php" class="nav-btn">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="main-registro">
    <div class="contenedor-formulario" style="max-width: 600px;">
      <h2>Editar Tu Reseña</h2>

      <form action="editar.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($resena['id']) ?>">
        <input type="hidden" name="pelicula" value="<?= htmlspecialchars($resena['pelicula']) ?>">

        <div class="grupo-input">
          <label>Película:</label>
          <input type="text" value="<?= htmlspecialchars($resena['pelicula']) ?>" disabled style="opacity: 0.7;">
        </div>

        <div class="grupo-input" style="margin-top: 15px;">
          <label for="input-estrellas">Tu calificación:</label>
          <div style="display: flex; align-items: center; gap: 15px; margin-top: 5px;">
            <input type="range" id="input-estrellas" name="calificacion" min="0.5" max="5" step="0.5" value="<?= htmlspecialchars($resena['calificacion']) ?>" style="flex: 1; accent-color: #e94560; cursor: pointer;">
            <span id="valor-estrellas" style="font-weight: bold; color: #ffc107; font-size: 1.1rem; min-width: 90px;">⭐ <?= number_format((float)$resena['calificacion'], 1) ?> / 5</span>
          </div>
        </div>

        <div class="grupo-input">
          <label for="descripcion">Descripción / Opinión de la película:</label>
          <textarea id="descripcion" name="descripcion" rows="4" required class="input-textarea"><?= htmlspecialchars($resena['descripcion']) ?></textarea>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 10px;">Guardar Cambios</button>
        <a href="calificar.php?pelicula=<?= urlencode($resena['pelicula']) ?>" class="link-volver">← Cancelar y volver</a>
      </form>
    </div>
  </main>

  <footer class="footer">
    <p>© 2026 Clapperboard</p>
  </footer>

  <script src="app.js?v=4"></script>
</body>
</html>