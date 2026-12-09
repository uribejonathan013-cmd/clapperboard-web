<?php
require_once 'verificar_sesion.php';
require_once 'Conexion.php';

// 1. Verificar rol de editor en el servidor
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'editor') {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: agregar_pelicula.php");
    exit;
}

// 2. Sanitizar textos y URL de imagen
$titulo = trim(strip_tags($_POST['titulo'] ?? ''));
$genero = trim(strip_tags($_POST['genero'] ?? ''));
$imagen = trim($_POST['imagen'] ?? '');

if (empty($titulo) || empty($genero) || empty($imagen)) {
    die("<script>alert('Error: Todos los campos y la URL del póster son obligatorios.'); window.history.back();</script>");
}

// 3. Validar formato de URL segura (http o https)
if (!filter_var($imagen, FILTER_VALIDATE_URL) || !preg_match('/^https?:\/\//i', $imagen)) {
    die("<script>alert('Error: Ingresa una URL válida que comience con http:// o https://'); window.history.back();</script>");
}

// 4. Guardar en TiDB Cloud / MySQL con PDO
try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $stmt = $pdo->prepare("INSERT INTO peliculas (titulo, genero, imagen) VALUES (:titulo, :genero, :imagen)");
    $stmt->execute([
        ':titulo' => $titulo,
        ':genero' => $genero,
        ':imagen' => $imagen
    ]);

    header("Location: agregar_pelicula.php?msg=ok");
    exit;

} catch (PDOException $e) {
    die("Error al registrar la película: " . htmlspecialchars($e->getMessage()));
}
