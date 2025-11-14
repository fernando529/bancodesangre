<?php
session_start();
include 'conexion.php'; 

$correo = $_POST['correo'];
$password_ingresada = $_POST['password'];

$stmt = $conexion->prepare("SELECT id, nombre, password FROM pacientes WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $paciente = $resultado->fetch_assoc();
    
    if (password_verify($password_ingresada, $paciente['password'])) {
        
        $_SESSION['usuario_id'] = $paciente['id'];
        $_SESSION['usuario_nombre'] = $paciente['nombre'];
        $_SESSION['usuario_tipo'] = 'paciente';
        
        $stmt->close();
        $conexion->close();
        header("Location: dashboard_paciente.php");
        exit();
        
    } else {
        // Contraseña incorrecta
        $stmt->close();
        $conexion->close();
        header("Location: login_paciente.html?error=pass");
        exit();
    }
} else {
    // Usuario no encontrado
    $stmt->close();
    $conexion->close();
    header("Location: login_paciente.html?error=user");
    exit();
}
?>