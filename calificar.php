<?php
require_once 'verificar_sesion.php';
require_once 'Conexion.php';

$conexion = new Conexion();
$pdo = $conexion->conectar();

// Consultar todas las películas y todas las reseñas
$peliculas = $pdo->query("SELECT * FROM peliculas ORDER BY id ASC")->fetchAll();
$resenas   = $pdo->query("SELECT * FROM resenas ORDER BY id DESC")->fetchAll();

// Película preseleccionada
$peliculaInicial = $_GET['pelicula'] ?? ($peliculas[0]['titulo'] ?? '');
$usuarioActualId = $_SESSION['usuario_id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clapperboard - Calificar y Reseñar Películas</title>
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
    
    <!-- CONTENEDOR PRINCIPAL: BUSCADOR + FICHA DE PELÍCULA + FORMULARIO -->
    <div class="contenedor-formulario" style="max-width: 750px; margin: 0 auto 40px auto;">
      <h2>Calificar Película</h2>

      <?php if (isset($_GET['msg'])): ?>
        <div class="alerta-crud">
          <?php
            if ($_GET['msg'] === 'creado') echo '✅ ¡Tu calificación y reseña se guardaron en la base de datos!';
            if ($_GET['msg'] === 'actualizado') echo '✏️ Reseña actualizada correctamente.';
            if ($_GET['msg'] === 'eliminado') echo '🗑️ Reseña eliminada de la base de datos.';
          ?>
        </div>
      <?php endif; ?>

      <form id="form-crud-resena" action="guardar.php" method="POST">
        
        <!-- 1. BUSCADOR ESCRIBIENDO -->
        <div class="grupo-input">
          <label for="buscador-pelicula">Busca y selecciona la película:</label>
          <input type="text" 
                 id="buscador-pelicula" 
                 name="pelicula" 
                 list="lista-peliculas" 
                 value="<?= htmlspecialchars($peliculaInicial) ?>" 
                 placeholder="Escribe el nombre de la película..." 
                 autocomplete="off" 
                 required>
          <datalist id="lista-peliculas">
            <?php foreach ($peliculas as $peli): ?>
              <option value="<?= htmlspecialchars($peli['titulo']) ?>"></option>
            <?php endforeach; ?>
          </datalist>
        </div>

        <!-- 2. FICHA VISUAL DE LA PELÍCULA -->
        <div id="ficha-pelicula" style="display: flex; gap: 20px; align-items: center; background: #1a1a2e; padding: 15px; border-radius: 8px; border: 1px solid #0f3460; margin: 18px 0;">
          <img id="ficha-imagen" src="" alt="Póster" style="width: 110px; height: 165px; object-fit: cover; border-radius: 6px; flex-shrink: 0;">
          <div style="flex: 1;">
            <h3 id="ficha-titulo" style="border: none; padding: 0; margin-bottom: 4px; font-size: 1.3rem;"></h3>
            <p id="ficha-genero" style="color: #aaa; font-size: 0.9rem; margin-bottom: 12px;"></p>
            
            <div style="display: flex; flex-wrap: wrap; gap: 15px; font-size: 0.95rem;">
              <div style="background: #16213e; padding: 8px 12px; border-radius: 6px; border: 1px solid #0f3460;">
                <span style="color: #aaa; display: block; font-size: 0.78rem;">Aprobación</span>
                <strong id="ficha-porcentaje" style="color: #38a169; font-size: 1.15rem;">0%</strong>
              </div>
              <div style="background: #16213e; padding: 8px 12px; border-radius: 6px; border: 1px solid #0f3460;">
                <span style="color: #aaa; display: block; font-size: 0.78rem;">Promedio</span>
                <strong id="ficha-promedio" style="color: #ffc107; font-size: 1.15rem;">⭐ 0.0 / 5</strong>
              </div>
              <div style="background: #16213e; padding: 8px 12px; border-radius: 6px; border: 1px solid #0f3460;">
                <span style="color: #aaa; display: block; font-size: 0.78rem;">Calificaciones</span>
                <strong id="ficha-usuarios" style="color: #ffffff; font-size: 1.15rem;">0</strong>
              </div>
            </div>
          </div>
        </div>

        <!-- 3. CALIFICACIÓN Y RESEÑA -->
        <div class="grupo-input" style="margin-top: 15px;">
          <label for="input-estrellas">Tu calificación:</label>
          <div style="display: flex; align-items: center; gap: 15px; margin-top: 5px;">
            <input type="range" id="input-estrellas" name="calificacion" min="0.5" max="5" step="0.5" value="5" style="flex: 1; accent-color: #e94560; cursor: pointer;">
            <span id="valor-estrellas" style="font-weight: bold; color: #ffc107; font-size: 1.1rem; min-width: 90px;">⭐ 5.0 / 5</span>
          </div>
        </div>

        <div class="grupo-input">
          <label for="descripcion">Descripción / Opinión de la película:</label>
          <textarea id="descripcion" name="descripcion" rows="3" required placeholder="Escribe qué te pareció la película..." class="input-textarea"></textarea>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 10px;">Publicar Reseña</button>
        <a href="./index.php" class="link-volver">← Volver al inicio</a>
      </form>
    </div>

    <!-- TABLA DINÁMICA ALINEADA -->
    <h3 id="titulo-tabla-resenas">Reseñas de la Película</h3>
    <div class="contenedor-tabla">
      <table class="tabla-crud" style="border-collapse: collapse;">
        <thead>
          <tr>
            <th>Usuario</th>
            <th>Película</th>
            <th>Calificación</th>
            <th>Descripción / Reseña</th>
            <th>Fecha</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="cuerpo-tabla-resenas">
          <?php foreach ($resenas as $item): ?>
            <tr class="fila-resena" data-pelicula="<?= htmlspecialchars($item['pelicula']) ?>" data-calificacion="<?= (float)$item['calificacion'] ?>">
              <td style="color: #ffc107; font-weight: bold; vertical-align: middle;"><?= htmlspecialchars($item['usuario_nombre']) ?></td>
              <td style="vertical-align: middle;"><strong><?= htmlspecialchars($item['pelicula']) ?></strong></td>
              <td style="color: #ffc107; font-weight: bold; vertical-align: middle; white-space: nowrap;">⭐ <?= number_format((float)$item['calificacion'], 1) ?> / 5</td>
              <td style="vertical-align: middle;"><?= htmlspecialchars($item['descripcion']) ?></td>
              <td style="vertical-align: middle; white-space: nowrap;"><?= htmlspecialchars($item['fecha_creacion']) ?></td>
              <td style="vertical-align: middle;">
                <?php if ((int)$item['usuario_id'] === (int)$usuarioActualId): ?>
                  <div class="acciones-crud">
                    <a href="editar.php?id=<?= $item['id'] ?>" class="btn-accion btn-editar">Editar</a>
                    <a href="eliminar.php?id=<?= $item['id'] ?>" 
                       class="btn-accion btn-eliminar"
                       onclick="return confirm('¿Seguro que deseas eliminar tu reseña de \'<?= htmlspecialchars($item['pelicula'], ENT_QUOTES) ?>\'?');">
                       Eliminar
                    </a>
                  </div>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <tr id="fila-sin-resenas" style="display: none;">
            <td colspan="6" style="text-align: center; padding: 20px; color: #aaa;">Aún no hay calificaciones para esta película. ¡Sé el primero en opinar!</td>
          </tr>
        </tbody>
      </table>
    </div>

  </main>

  <footer class="footer">
    <p>© 2026 Clapperboard</p>
  </footer>

  <script>
    const CATALOGO_PELICULAS = <?= json_encode($peliculas, JSON_UNESCAPED_UNICODE) ?>;
  </script>
  <script src="app.js?v=4"></script>
</body>
</html>