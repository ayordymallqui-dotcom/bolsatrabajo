<?php
session_start();

if(!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1){
    header("Location: ../login.php");
    exit;
}
?>

<h2>Página en construcción</h2>

<a href="index.php">Volver</a>