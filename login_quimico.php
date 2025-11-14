<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $query = $conexion->prepare("SELECT id, nombre, tipo_usuario, ciudad FROM usuarios WHERE usuario = ? AND clave = ? AND tipo_usuario = 'quimico'");
    $query->bind_param("ss", $usuario, $clave);
    $query->execute();
    $resultado = $query->get_result();

    if ($resultado->num_rows === 1) {
        $user = $resultado->fetch_assoc();

        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['usuario_tipo'] = $user['tipo_usuario'];
        $_SESSION['usuario_ciudad'] = $user['ciudad'];

        header("Location: dashboard_quimico.php");
        exit();
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos.'); window.location.href='login_quimico.html';</script>";
        exit();
    }
}
?>
