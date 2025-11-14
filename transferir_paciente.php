<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paciente_id = $_POST['paciente_id'];
    $nueva_ciudad = $_POST['nueva_ciudad'];

    if (!empty($nueva_ciudad)) {
        $stmt = $conexion->prepare("UPDATE donadores SET ciudad=? WHERE id=?");
        $stmt->bind_param("si", $nueva_ciudad, $paciente_id);
        if ($stmt->execute()) {
            header("Location: dashboard_admin.php?msg=transferido");
        } else {
            echo "Error al transferir paciente.";
        }
    } else {
        echo "Seleccione una ciudad válida.";
    }
}
?>
