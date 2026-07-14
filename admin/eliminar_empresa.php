<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET["id"];

$sql = "DELETE FROM empresas WHERE id_empresa = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    header("Location: empresas.php");
    exit;

} else {

    echo "Error al eliminar: " . mysqli_error($conexion);

}
?>