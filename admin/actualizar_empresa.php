<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$id = $_POST["id_empresa"];
$nombre = trim($_POST["nombre_empresa"]);
$correo = trim($_POST["correo"]);
$telefono = trim($_POST["telefono"]);
$direccion = trim($_POST["direccion"]);
$descripcion = trim($_POST["descripcion"]);

$sql = "UPDATE empresas
SET
nombre_empresa=?,
correo=?,
telefono=?,
direccion=?,
descripcion=?
WHERE id_empresa=?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssssi",
    $nombre,
    $correo,
    $telefono,
    $direccion,
    $descripcion,
    $id
);

if (mysqli_stmt_execute($stmt)) {

    header("Location: empresas.php");
    exit;

} else {

    echo "Error al actualizar: " . mysqli_error($conexion);

}
?>