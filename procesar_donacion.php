<?php
session_start();
include 'conexion.php';

// --- ¡SEGURIDAD! ---
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    die("Acceso denegado.");
}

// 1. Obtener todos los datos del formulario
$solicitud_id = $_POST['solicitud_id'];
$donador_id = $_POST['donador_id'];
$admin_id = $_POST['admin_id'];
$ciudad = $_POST['ciudad'];
$tipo_sangre = $_POST['tipo_sangre'];

// Datos de Pruebas Médicas
$vih = $_POST['vih'];
$hepatitis_b = $_POST['hepatitis_b'];
$hepatitis_c = $_POST['hepatitis_c'];
$sifilis = $_POST['sifilis'];
$chagas = $_POST['chagas'];

// Datos de Inventario
$componente = $_POST['componente'];
$volumen_ml = $_POST['volumen_ml'];
$fecha_extraccion = $_POST['fecha_extraccion'];
$fecha_expiracion = $_POST['fecha_expiracion'];

// 2. Determinar si la sangre es apta
$es_apta = (
    $vih == 'Negativo' &&
    $hepatitis_b == 'Negativo' &&
    $hepatitis_c == 'Negativo' &&
    $sifilis == 'Negativo' &&
    $chagas == 'Negativo'
);

// 3. Iniciar Transacción
$conexion->begin_transaction();

try {
    
    // --- PASO A: Registrar los resultados de las pruebas SIEMPRE ---
    $stmt_pruebas = $conexion->prepare(
        "INSERT INTO pruebas_medicas (donador_id, fecha, vih, hepatitis_b, hepatitis_c, sifilis, chagas) 
         VALUES (?, CURDATE(), ?, ?, ?, ?, ?)"
    );
    $stmt_pruebas->bind_param("isssss", $donador_id, $vih, $hepatitis_b, $hepatitis_c, $sifilis, $chagas);
    $stmt_pruebas->execute();
    $stmt_pruebas->close();
    
    // --- PASO B: Si la sangre es APTA, agregarla al inventario ---
    if ($es_apta) {
        $stmt_inventario = $conexion->prepare(
            "INSERT INTO inventario_sangre (tipo_sangre, componente, volumen_ml, fecha_extraccion, fecha_expiracion, estado, ciudad)
             VALUES (?, ?, ?, ?, ?, 'Disponible', ?)"
        );
        $stmt_inventario->bind_param("ssisss", $tipo_sangre, $componente, $volumen_ml, $fecha_extraccion, $fecha_expiracion, $ciudad);
        $stmt_inventario->execute();
        $stmt_inventario->close();
        
        // Actualizar el estado de la solicitud
        $nuevo_estado_solicitud = 'Completada';
        $redirect_status = 'procesada';
        
        // Actualizar el estado del donador a 'Apto' (si no lo estaba ya)
        $conexion->query("UPDATE donadores SET estado = 'Apto' WHERE id = $donador_id");
        
    } else {
        // --- PASO C: Si la sangre NO ES APTA, descartarla ---
        
        // Actualizar el estado de la solicitud
        $nuevo_estado_solicitud = 'Rechazada';
        $redirect_status = 'descartada';
        
        // Marcar al donador como 'No Apto' permanentemente
        $conexion->query("UPDATE donadores SET estado = 'No Apto' WHERE id = $donador_id");
    }
    
    // --- PASO D: Actualizar la solicitud original para sacarla de la lista ---
    $stmt_solicitud = $conexion->prepare(
        "UPDATE solicitudes_donacion SET estado = ?, personal_validador_id = ?, fecha_validacion = NOW() WHERE id = ?"
    );
    $stmt_solicitud->bind_param("sii", $nuevo_estado_solicitud, $admin_id, $solicitud_id);
    $stmt_solicitud->execute();
    $stmt_solicitud->close();

    // --- PASO E: Confirmar todos los cambios ---
    $conexion->commit();
    $conexion->close();
    
    // Redirigir de vuelta al dashboard con el estado correcto
    header("Location: dashboard_admin.php?status=$redirect_status");
    exit();

} catch (Exception $e) {
    // --- PASO F: Si algo falló, revertir todo ---
    $conexion->rollback();
    $conexion->close();
    
    header("Location: dashboard_admin.php?status=error&msg=" . urlencode($e->getMessage()));
    exit();
}
?>