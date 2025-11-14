<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "banco_sangre_chiapas"; // ¡La base de datos centralizada!

$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
$conexion->set_charset("utf8");
?>