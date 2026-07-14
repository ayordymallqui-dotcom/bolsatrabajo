<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$id_empresa = $_POST["id_empresa"];
$titulo = trim($_POST["titulo"]);
$descripcion = trim($_POST["descripcion"]);
$salario = $_POST["salario"];
$modalidad = $_POST["modalidad"];
$ubicacion = trim($_POST["ubicacion"]);
$fecha_cierre = $_POST["fecha_cierre"];

$sql = "INSERT INTO vacantes
(id_empresa, titulo, descripcion, salario, modalidad, ubicacion, fecha_cierre)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "issdsss",
    $id_empresa,
    $titulo,
    $descripcion,
    $salario,
    $modalidad,
    $ubicacion,
    $fecha_cierre
);

if (mysqli_stmt_execute($stmt)) {

    header("Location: vacantes.php");
    exit;

} else {

    die("Error al guardar la vacante: " . mysqli_error($conexion));

}
?>