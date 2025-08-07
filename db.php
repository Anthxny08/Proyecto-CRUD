<?php
$conexion = new mysqli("localhost", "root", "", "CRUD");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
