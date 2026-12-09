<?php
session_start();
require_once 'Conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.html");
    exit;
}

// 1. Validación dual en el backend
$email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    die("<script>alert('Error: Debes ingresar tu correo y contraseña.'); window.location.href='login.html';</script>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    die("<script>alert('Error: Formato de credenciales inválido.'); window.location.href='login.html';</script>");
}

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    // 2. Buscar usuario por correo mediante consulta preparada
    $stmt = $pdo->prepare("SELECT id, nombre, email, password, rol FROM usuarios WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch();

    // 3. Verificar hash criptográfico y crear variables de sesión
    if ($usuario && password_verify($password, $usuario['password'])) {
        session_regenerate_id(true); // Previene Session Fixation
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre']     = $usuario['nombre'];
        $_SESSION['email']      = $usuario['email'];
        $_SESSION['rol']        = $usuario['rol'];

        header("Location: calificar.php");
        exit;
    } else {
        die("<script>alert('Credenciales incorrectas. Verifica tu correo o contraseña.'); window.location.href='login.html';</script>");
    }

} catch (PDOException $e) {
    die("Error de autenticación: " . htmlspecialchars($e->getMessage()));
}