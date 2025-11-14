<?php
session_start();
include 'conexion.php';

// --- ¡SEGURIDAD! ---
// 1. Verificar que el admin esté logueado
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    die("Acceso denegado.");
}

// 2. Verificar que los datos vengan por POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Método no permitido.");
}

// --- Obtener datos del formulario ---
$solicitud_id = $_POST['solicitud_id'];
$nuevo_estado = $_POST['nuevo_estado'];
$admin_id = $_POST['admin_id']; // El ID del admin que aprobó/rechazó

// Validar que el estado sea uno de los permitidos
if (!in_array($nuevo_estado, ['Aprobada', 'Rechazada'])) {
    die("Estado no válido.");
}

// --- Preparar y ejecutar la consulta de ACTUALIZACIÓN ---
try {
    $stmt = $conexion->prepare(
        "UPDATE solicitudes_donacion 
         SET estado = ?, personal_validador_id = ?, fecha_validacion = NOW()
         WHERE id = ?"
    );
    // s(string) = estado, i(integer) = admin_id, i(integer) = solicitud_id
    $stmt->bind_param("sii", $nuevo_estado, $admin_id, $solicitud_id);

    if ($stmt->execute()) {
        // Éxito
        $stmt->close();
        $conexion->close();
        // Redirigir de vuelta al dashboard con un mensaje de éxito
        header("Location: dashboard_admin.php?status=updated");
        exit();
    } else {
        throw new Exception($stmt->error);
    }

} catch (Exception $e) {
    // Manejar error
    $error_msg = "Error al actualizar: " . $e->getMessage();
    
    if (isset($stmt)) $stmt->close();
    $conexion->close();
    // Redirigir de vuelta al dashboard con un mensaje de error
    // (En una app real, esto sería más robusto)
    header("Location: dashboard_admin.php?status=error&msg=" . urlencode($error_msg));
    exit();
}
?>