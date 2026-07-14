<?php
require("conexion.php");

$nombres = trim($_POST["nombres"]);
$apellidos = trim($_POST["apellidos"]);
$correo = trim($_POST["correo"]);
$password = $_POST["password"];
$confirmar = $_POST["confirmar_password"];

// Verificar correo institucional
if (!str_ends_with(strtolower($correo), "@seoane.edu.pe")) {
    header("Location: registrar.php?error=correo");
    exit;
}

// Verificar que las contraseñas coincidan
if ($password != $confirmar) {
    header("Location: registrar.php?error=coinciden");
    exit;
}

// Verificar seguridad de la contraseña
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
    header("Location: registrar.php?error=password");
    exit;
}

// Verificar si el correo ya existe
$sql = "SELECT id_usuario FROM usuarios WHERE correo = ?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "s", $correo);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    header("Location: registrar.php?error=registrado");
    exit;
}

// Encriptar contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Registrar usuario
$sql = "INSERT INTO usuarios (nombres, apellidos, correo, id_rol, password)
VALUES (?, ?, ?, 2, ?)";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nombres, $apellidos, $correo, $passwordHash);

if (mysqli_stmt_execute($stmt)) {

    header("Location: login.php?registro=ok");
    exit;

} else {

    header("Location: registrar.php?error=general");
    exit;

}

mysqli_close($conexion);
?>