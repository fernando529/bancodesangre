<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'quimico') {
    header("Location: login_quimico.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['muestra_id'])) {
    $muestra_id = $_POST['muestra_id'];
    $ciudad = $_SESSION['usuario_ciudad'];

    // Obtener datos de la muestra y donador
    $query = $conexion->prepare("
        SELECT m.id_donador, d.tipo_sangre 
        FROM muestras m 
        JOIN donadores d ON m.id_donador = d.id 
        WHERE m.id = ?
    ");
    $query->bind_param("i", $muestra_id);
    $query->execute();
    $resultado = $query->get_result();

    if ($resultado->num_rows > 0) {
        $data = $resultado->fetch_assoc();
        $donador_id = $data['id_donador'];
        $tipo_sangre = $data['tipo_sangre'];

        // 1️⃣ Marcar muestra como procesada
        $update = $conexion->prepare("UPDATE muestras SET estado='Procesada' WHERE id=?");
        $update->bind_param("i", $muestra_id);
        $update->execute();

        // 2️⃣ Agregar al inventario de sangre disponible
        $insert = $conexion->prepare("INSERT INTO inventario_sangre (id_donador, tipo_sangre, estado, ciudad) VALUES (?, ?, 'Disponible', ?)");
        $insert->bind_param("iss", $donador_id, $tipo_sangre, $ciudad);
        $insert->execute();

        echo "<script>alert('✅ Muestra procesada y añadida al inventario.'); window.location.href='dashboard_quimico.php';</script>";
    } else {
        echo "<script>alert('❌ No se encontró la muestra.'); window.location.href='dashboard_quimico.php';</script>";
    }
} else {
    header("Location: dashboard_quimico.php");
    exit();
}
?>
