<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 2) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET["id"])) {
    header("Location: vacantes.php");
    exit;
}

$id_vacante = intval($_GET["id"]);
$id_usuario = $_SESSION["id_usuario"];

// Verificar si ya postuló
$sql = "SELECT id_postulacion
        FROM postulaciones
        WHERE id_usuario=? AND id_vacante=?";

$stmt = mysqli_prepare($conexion,$sql);
mysqli_stmt_bind_param($stmt,"ii",$id_usuario,$id_vacante);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if(mysqli_stmt_num_rows($stmt)>0){
    header("Location: vacantes.php?mensaje=ya");
    exit;
}

// Registrar postulación
$sql="INSERT INTO postulaciones
(id_usuario,id_vacante,estado)
VALUES (?,?,'En revisión')";

$stmt=mysqli_prepare($conexion,$sql);
mysqli_stmt_bind_param($stmt,"ii",$id_usuario,$id_vacante);
mysqli_stmt_execute($stmt);

header("Location: mis_postulaciones.php");
exit;
?>