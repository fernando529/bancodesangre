<?php
session_start();
include 'conexion.php'; 

$correo = $_POST['correo'];
$password_ingresada = $_POST['password'];

$stmt = $conexion->prepare("SELECT id, nombre, rol, ciudad, password FROM personal_medico WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $admin = $resultado->fetch_assoc();
    
    if (password_verify($password_ingresada, $admin['password'])) {
        
        if ($admin['rol'] == 'Químico' || $admin['rol'] == 'Paramédico') {
            
            $_SESSION['usuario_id'] = $admin['id'];
            $_SESSION['usuario_nombre'] = $admin['nombre'];
            $_SESSION['usuario_rol'] = $admin['rol'];
            $_SESSION['usuario_ciudad'] = $admin['ciudad'];
            $_SESSION['usuario_tipo'] = 'admin';
            
            $stmt->close();
            $conexion->close();
            header("Location: dashboard_admin.php");
            exit();
            
        } else {
            // Rol no autorizado
            $stmt->close();
            $conexion->close();
            header("Location: login_admin.html?error=rol");
            exit();
        }
        
    } else {
        // Contraseña incorrecta
        $stmt->close();
        $conexion->close();
        header("Location: login_admin.html?error=pass");
        exit();
    }
} else {
    // Usuario no encontrado
    $stmt->close();
    $conexion->close();
    header("Location: login_admin.html?error=user");
    exit();
}
?>