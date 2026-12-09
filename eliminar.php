<?php
require_once 'verificar_sesion.php';
require_once 'Conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: calificar.php");
    exit;
}

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();
    $usuarioActualId = $_SESSION['usuario_id'];

    // Obtener la película antes de borrar para redirigir a ella y verificar autoría
    $stmtCheck = $pdo->prepare("SELECT pelicula FROM resenas WHERE id = :id AND usuario_id = :usuario_id");
    $stmtCheck->execute([
        ':id'         => $id,
        ':usuario_id' => $usuarioActualId
    ]);
    $resena = $stmtCheck->fetch();

    if (!$resena) {
        die("<script>alert('Acceso denegado: No puedes eliminar la reseña de otro usuario.'); window.location.href='calificar.php';</script>");
    }

    $stmtDel = $pdo->prepare("DELETE FROM resenas WHERE id = :id AND usuario_id = :usuario_id");
    $stmtDel->execute([
        ':id'         => $id,
        ':usuario_id' => $usuarioActualId
    ]);

    header("Location: calificar.php?pelicula=" . urlencode($resena['pelicula']) . "&msg=eliminado");
    exit;

} catch (PDOException $e) {
    die("Error al eliminar la reseña: " . htmlspecialchars($e->getMessage()));
}