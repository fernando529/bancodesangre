<?php
// Muestra errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';

// 1. Verificar que los datos vengan por POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Método no permitido.");
}

// --- Obtener datos del formulario ---
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password_plana = $_POST['password'];
$rol = $_POST['rol'];
$ciudad = $_POST['ciudad'];
$cedula = $_POST['cedula'] ?? null; // Opcional

// --- Validar datos (básico) ---
if (empty($nombre) || empty($correo) || empty($password_plana) || empty($rol) || empty($ciudad)) {
    header("Location: registro_admin.html?error=Todos los campos son obligatorios");
    exit();
}

// --- Hashear la contraseña ---
$password_hasheada = password_hash($password_plana, PASSWORD_DEFAULT);

// --- Preparar y ejecutar la consulta ---
try {
    $stmt = $conexion->prepare(
        "INSERT INTO personal_medico (nombre, rol, cedula_profesional, correo, ciudad, password) 
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssss", $nombre, $rol, $cedula, $correo, $ciudad, $password_hasheada);

    if ($stmt->execute()) {
        // Éxito: Redirigir al login de admin
        $stmt->close();
        $conexion->close();
        header("Location: login_admin.html?registro=exitoso");
        exit();
    } else {
        throw new Exception($stmt->error);
    }

} catch (Exception $e) {
    // Manejar error (ej. correo duplicado)
    $error_msg = "Error al registrar: " . $e->getMessage();
    if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
        $error_msg = "Error: El correo electrónico '$correo' ya está registrado.";
    }
    
    if (isset($stmt)) $stmt->close();
    $conexion->close();
    header("Location: registro_admin.html?error=" . urlencode($error_msg));
    exit();
}
?>