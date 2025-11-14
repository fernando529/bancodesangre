<?php
// ¡AÑADIDO! Esto es necesario para pasar datos a la página de éxito
session_start(); 

ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';

// --- 1. OBTENER TODOS LOS DATOS ---
$correo = $_POST['correo'];
$password_plana = $_POST['password'];
// ... (todos los demás POST)
$nombre = $_POST['nombre'];
$curp = $_POST['curp'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$sexo = $_POST['sexo'];
$tipo_sangre = $_POST['tipo_sangre'] ?? null;
$telefono = $_POST['telefono'];
$ciudad = $_POST['ciudad'];
$direccion = $_POST['direccion'] ?? null;
$enfermedades = $_POST['enfermedades'];
$alergias = $_POST['alergias'];
$medicamentos = $_POST['medicamentos'];
$tatuajes = $_POST['tatuajes'];
$fecha_cita = $_POST['fecha_cita_propuesta'];
$ciudad_solicitud = $_POST['ciudad']; 

// --- 2. PREPARAR DATOS COMPUESTOS ---
$password_hasheada = password_hash($password_plana, PASSWORD_DEFAULT);

$observaciones = "--- CUESTIONARIO MÉDICO PRELIMINAR ---" . "\n";
$observaciones .= "Tatuajes/Perforaciones: " . $tatuajes . "\n";
$observaciones .= "Enfermedades reportadas: " . ($enfermedades ? $enfermedades : "Ninguna") . "\n";
$observaciones .= "Alergias reportadas: " . ($alergias ? $alergias : "Ninguna") . "\n";
$observaciones .= "Medicamentos actuales: " . ($medicamentos ? $medicamentos : "Ninguno") . "\n";

// --- 3. INICIAR TRANSACCIÓN ---
$conexion->begin_transaction();

try {
    // --- PASO A: Insertar en la tabla 'pacientes' ---
    $stmt1 = $conexion->prepare(
        "INSERT INTO pacientes (curp, nombre, correo, password, sexo, fecha_nacimiento, tipo_sangre, direccion, telefono, enfermedades, alergias, ciudad) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt1->bind_param("ssssssssssss", 
        $curp, $nombre, $correo, $password_hasheada, $sexo, $fecha_nacimiento, $tipo_sangre, $direccion, $telefono, $enfermedades, $alergias, $ciudad
    );
    if (!$stmt1->execute()) {
        throw new Exception("Error al crear la cuenta de paciente: " . $stmt1->error);
    }

    // --- PASO B: Insertar en la tabla 'donadores' ---
    $stmt2 = $conexion->prepare(
        "INSERT INTO donadores (curp, nombre, sexo, fecha_nacimiento, tipo_sangre, telefono, correo, ciudad, estado, observaciones) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pendiente de aptitud', ?)"
    );
    $stmt2->bind_param("sssssssss", 
        $curp, $nombre, $sexo, $fecha_nacimiento, $tipo_sangre, $telefono, $correo, $ciudad, $observaciones
    );
    if (!$stmt2->execute()) {
        throw new Exception("Error al crear el perfil de donador: " . $stmt2->error);
    }

    // --- PASO C: Obtener el ID del donador ---
    $nuevo_donador_id = $conexion->insert_id;
    
    // --- PASO D: Insertar en la tabla 'solicitudes_donacion' ---
    $stmt3 = $conexion->prepare(
        "INSERT INTO solicitudes_donacion (donador_id, ciudad, fecha_cita_propuesta, estado) 
         VALUES (?, ?, ?, 'Pendiente')"
    );
    $stmt3->bind_param("iss", $nuevo_donador_id, $ciudad_solicitud, $fecha_cita);
    if (!$stmt3->execute()) {
        throw new Exception("Error al crear la solicitud de donación: " . $stmt3->error);
    }

    // --- PASO E: Confirmar cambios ---
    $conexion->commit();
    
    // --- ¡CAMBIO IMPORTANTE! ---
    // Guardamos los datos que mostraremos en la página de éxito
    $_SESSION['registro_exitoso_nombre'] = $nombre;
    $_SESSION['registro_exitoso_fecha'] = $fecha_cita;
    // --- FIN DEL CAMBIO ---

    $stmt1->close();
    $stmt2->close();
    $stmt3->close();
    $conexion->close();
    
    // --- ¡CAMBIO IMPORTANTE! ---
    // Redirigimos a la nueva página de éxito en lugar del login
    header("Location: registro_exitoso.php");
    exit();

} catch (Exception $e) {
    // ... (tu código de 'catch' sigue igual)
    $conexion->rollback();
    if (isset($stmt1)) $stmt1->close();
    if (isset($stmt2)) $stmt2->close();
    if (isset($stmt3)) $stmt3->close();
    $conexion->close();
    header("Location: registro_paciente.html?error=" . urlencode($e->getMessage()));
    exit();
}
?>