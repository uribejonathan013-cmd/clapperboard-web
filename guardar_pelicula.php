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

// 2. Sanitizar textos
$titulo = trim(strip_tags($_POST['titulo'] ?? ''));
$genero = trim(strip_tags($_POST['genero'] ?? ''));

if (empty($titulo) || empty($genero) || !isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
    die("<script>alert('Error: Todos los campos y la imagen son obligatorios.'); window.history.back();</script>");
}

// 3. Validar extensión y tipo de imagen
$archivoTmp  = $_FILES['imagen']['tmp_name'];
$nombreOrig  = $_FILES['imagen']['name'];
$extension   = strtolower(pathinfo($nombreOrig, PATHINFO_EXTENSION));
$permitidas  = ['jpg', 'jpeg', 'png', 'webp'];

if (!in_array($extension, $permitidas)) {
    die("<script>alert('Error: Solo se permiten imágenes JPG, PNG o WEBP.'); window.history.back();</script>");
}

// Generar nombre único para evitar sobrescribir imágenes existentes
$nombreArchivo = uniqid('poster_') . '.' . $extension;
$rutaDestino   = __DIR__ . '/img/' . $nombreArchivo;

if (!move_uploaded_file($archivoTmp, $rutaDestino)) {
    die("<script>alert('Error al guardar la imagen en el servidor. Verifica permisos de la carpeta img.'); window.history.back();</script>");
}

// 4. Guardar en MySQL con PDO
try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    $stmt = $pdo->prepare("INSERT INTO peliculas (titulo, genero, imagen) VALUES (:titulo, :genero, :imagen)");
    $stmt->execute([
        ':titulo' => $titulo,
        ':genero' => $genero,
        ':imagen' => $nombreArchivo
    ]);

    header("Location: agregar_pelicula.php?msg=ok");
    exit;

} catch (PDOException $e) {
    die("Error al registrar la película: " . htmlspecialchars($e->getMessage()));
}