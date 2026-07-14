<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET["id"])) {
    die("ID de la vacante no recibido.");
}

$id_vacante = $_GET["id"];

// Eliminar la vacante
$sql = "DELETE FROM vacantes WHERE id_vacante = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_vacante);

if (mysqli_stmt_execute($stmt)) {

    header("Location: vacantes.php");
    exit;

} else {

    die("Error al eliminar la vacante: " . mysqli_error($conexion));

}
?>