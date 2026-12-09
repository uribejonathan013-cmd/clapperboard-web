<?php
require_once 'verificar_sesion.php';
require_once 'Conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: calificar.php");
    exit;
}

// 1. Sanitizar entradas y obtener datos de la sesión activa
$usuario_id     = $_SESSION['usuario_id'];
$usuario_nombre = $_SESSION['nombre'];
$pelicula       = trim(strip_tags($_POST['pelicula'] ?? ''));
$calificacion   = filter_input(INPUT_POST, 'calificacion', FILTER_VALIDATE_FLOAT);
$descripcion    = trim(strip_tags($_POST['descripcion'] ?? ''));

// 2. Validar en el servidor
if (empty($pelicula) || $calificacion === false || $calificacion < 0.5 || $calificacion > 5 || empty($descripcion)) {
    die("<script>alert('Error: Todos los campos son obligatorios y la calificación debe estar entre 0.5 y 5.'); window.history.back();</script>");
}

// 3. Insertar en MySQL guardando también el autor
try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $sql = "INSERT INTO resenas (usuario_id, usuario_nombre, pelicula, calificacion, descripcion) 
            VALUES (:usuario_id, :usuario_nombre, :pelicula, :calificacion, :descripcion)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':usuario_id'     => $usuario_id,
        ':usuario_nombre' => $usuario_nombre,
        ':pelicula'       => $pelicula,
        ':calificacion'   => $calificacion,
        ':descripcion'    => $descripcion
    ]);

    header("Location: calificar.php?pelicula=" . urlencode($pelicula) . "&msg=creado");
    exit;

} catch (PDOException $e) {
    die("Error al guardar la reseña: " . htmlspecialchars($e->getMessage()));
}