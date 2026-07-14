<?php
// Conexión a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "bolsa_trabajo");

// Verificar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// No cerrar la conexión aquí.
// Se cerrará automáticamente al terminar el script.
?>