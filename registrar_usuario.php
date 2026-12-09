<?php
require_once 'Conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registro.html");
    exit;
}

// 1. Recibir y sanitizar entradas en el servidor
$nombre           = trim(strip_tags($_POST['nombre'] ?? ''));
$email            = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password         = $_POST['password'] ?? '';
$confirmarPass    = $_POST['confirmar-password'] ?? '';
$telefono         = trim(strip_tags($_POST['telefono'] ?? ''));
$fechaNacimiento  = !empty($_POST['fecha']) ? $_POST['fecha'] : null;

// 2. Validación dual en el backend
if (empty($nombre) || empty($email) || empty($password)) {
    die("<script>alert('Error: Todos los campos obligatorios deben completarse.'); window.history.back();</script>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("<script>alert('Error: El formato del correo electrónico no es válido.'); window.history.back();</script>");
}

if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
    die("<script>alert('Error: La contraseña debe tener mínimo 8 caracteres, una mayúscula y un número.'); window.history.back();</script>");
}

if ($password !== $confirmarPass) {
    die("<script>alert('Error: Las contraseñas no coinciden.'); window.history.back();</script>");
}

try {
    $conexion = new Conexion();
    $pdo = $conexion->conectar();

    // Verificar si el correo ya está registrado
    $stmtCheck = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
    $stmtCheck->execute([':email' => $email]);
    if ($stmtCheck->fetch()) {
        die("<script>alert('Este correo electrónico ya está registrado. Inicia sesión.'); window.location.href='login.html';</script>");
    }

    // 3. Encriptación criptográfica irreversible con BCRYPT
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

    // 4. Inserción segura con consultas preparadas PDO
    $sql = "INSERT INTO usuarios (nombre, email, password, telefono, fecha_nacimiento, rol) 
            VALUES (:nombre, :email, :password, :telefono, :fecha_nacimiento, 'usuario')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre'           => $nombre,
        ':email'            => $email,
        ':password'         => $passwordHash,
        ':telefono'         => $telefono ?: null,
        ':fecha_nacimiento' => $fechaNacimiento
    ]);

    echo "<script>alert('✅ Registro exitoso. Ahora puedes iniciar sesión.'); window.location.href='login.html';</script>";
    exit;

} catch (PDOException $e) {
    die("Error en el servidor al registrar usuario: " . htmlspecialchars($e->getMessage()));
}