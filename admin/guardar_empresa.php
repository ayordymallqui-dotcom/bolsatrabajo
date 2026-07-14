<?php
session_start();
require("../conexion.php");

// Verificar que sea administrador
if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

// Obtener datos del formulario
$id_usuario = $_SESSION["id_usuario"];
$nombre_empresa = trim($_POST["nombre_empresa"]);
$correo = trim($_POST["correo"]);
$telefono = trim($_POST["telefono"]);
$direccion = trim($_POST["direccion"]);
$descripcion = trim($_POST["descripcion"]);

// Insertar empresa
$sql = "INSERT INTO empresas
(id_usuario, nombre_empresa, correo, telefono, direccion, descripcion)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "isssss",
    $id_usuario,
    $nombre_empresa,
    $correo,
    $telefono,
    $direccion,
    $descripcion
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: empresas.php");
    exit;
} else {
    echo "Error al guardar la empresa: " . mysqli_error($conexion);
}
?>