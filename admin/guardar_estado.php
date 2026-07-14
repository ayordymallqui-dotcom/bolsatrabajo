<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$id_postulacion = $_POST["id_postulacion"];
$estado = $_POST["estado"];

$sql = "UPDATE postulaciones
        SET estado = ?
        WHERE id_postulacion = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "si", $estado, $id_postulacion);

if (mysqli_stmt_execute($stmt)) {

    header("Location: postulaciones.php");
    exit;

} else {

    echo "Error al actualizar el estado.";

}
?>