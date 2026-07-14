<?php
session_start();

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 2) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>Panel del Egresado</title>
</head>

<body>

<h1>Panel del Egresado</h1>

<p>Bienvenido <b><?php echo $_SESSION["nombres"]; ?></b></p>

<hr>

<h3>Menú</h3>

<ul>

<li>
<a href="vacantes.php">
Ver Vacantes
</a>
</li>

<li>
<a href="mis_postulaciones.php">
Mis Postulaciones
</a>
</li>

<li>
<a href="../logout.php">
Cerrar sesión
</a>
</li>

</ul>

</body>
</html>