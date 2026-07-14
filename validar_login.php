<?php
session_start();
require("conexion.php");

$correo = trim($_POST["correo"]);
$password = $_POST["password"];

// Buscar usuario por correo
$sql = "SELECT * FROM usuarios WHERE correo = ? LIMIT 1";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "s", $correo);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultado) == 1) {

    $usuario = mysqli_fetch_assoc($resultado);

    // Verificar contraseña
    if (password_verify($password, $usuario["password"])) {

        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        $_SESSION["id_rol"] = $usuario["id_rol"];
        $_SESSION["nombres"] = $usuario["nombres"];

        // Actualizar último acceso
        $sql = "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $usuario["id_usuario"]);
        mysqli_stmt_execute($stmt);

        // Todos los usuarios vuelven a la página principal
        header("Location: index.php");
        exit;

    } else {

        header("Location: login.php?error=password");
        exit;

    }

} else {

    header("Location: login.php?error=correo");
    exit;

}

mysqli_close($conexion);
?>