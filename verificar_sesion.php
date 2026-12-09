<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bloquear acceso directo por URL si no existe sesión activa
if (!isset($_SESSION['usuario_id'])) {
    session_unset();
    session_destroy();
    header("Location: login.html?error=acceso_denegado");
    exit;
}