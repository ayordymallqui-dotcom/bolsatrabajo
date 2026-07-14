<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

// Obtener empresas
$sql = "SELECT * FROM empresas ORDER BY id_empresa DESC";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Empresas</title>
</head>

<body>

<h1>Gestión de Empresas</h1>

<p>Bienvenido, <b><?php echo $_SESSION["nombres"]; ?></b></p>

<a href="agregar_empresa.php">+ Nueva Empresa</a>

<br><br>

<table border="1" cellpadding="8">

    <tr>
        <th>ID</th>
        <th>Empresa</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Acciones</th>
    </tr>

    <?php
    if (mysqli_num_rows($resultado) > 0) {

        while ($fila = mysqli_fetch_assoc($resultado)) {
    ?>

    <tr>

        <td><?php echo $fila["id_empresa"]; ?></td>
        <td><?php echo $fila["nombre_empresa"]; ?></td>
        <td><?php echo $fila["correo"]; ?></td>
        <td><?php echo $fila["telefono"]; ?></td>

        <td>
            <a href="editar_empresa.php?id=<?php echo $fila["id_empresa"]; ?>">Editar</a> |
            <a href="eliminar_empresa.php?id=<?php echo $fila["id_empresa"]; ?>" onclick="return confirm('¿Eliminar esta empresa?')">Eliminar</a>
        </td>

    </tr>

    <?php
        }

    } else {
    ?>

    <tr>
        <td colspan="5">No hay empresas registradas.</td>
    </tr>

    <?php } ?>

</table>

<br>

<a href="index.php">← Volver al panel</a>

</body>

</html>