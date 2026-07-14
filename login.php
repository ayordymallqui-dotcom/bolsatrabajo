<?php
session_start();

if(isset($_SESSION["id_usuario"])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Iniciar sesión</title>

<link rel="stylesheet" href="login.css">

</head>

<body>

<div class="contenido">

<form class="card" action="validar_login.php" method="POST">

    <div class="card-titulo">
        Iniciar sesión
    </div>

    <div class="card-sub">
        Accede a miles de ofertas de empleo
    </div>

    <?php
    if(isset($_GET["error"])){

        $mensaje = "";

        switch($_GET["error"]){

            case "correo":
                $mensaje = "El correo no está registrado.";
                break;

            case "password":
                $mensaje = "La contraseña es incorrecta.";
                break;

            default:
                $mensaje = "Ocurrió un error al iniciar sesión.";
                break;
        }

        echo "<div class='mensaje-error'>$mensaje</div>";
    }
    ?>

    <div class="campo">
        <label>Correo electrónico</label>
        <input
            type="email"
            name="correo"
            placeholder="correo@seoane.edu.pe"
            pattern=".+@seoane\.edu\.pe"
            title="Ingrese un correo institucional @seoane.edu.pe"
            required>
    </div>

    <div class="campo">
        <label>Contraseña</label>
        <input
            type="password"
            name="password"
            placeholder="••••••••"
            required>
    </div>

    <div class="olvidaste">
        <a href="#">¿Olvidaste tu contraseña?</a>
    </div>

    <button type="submit" class="btn-ingresar">
        Ingresar
    </button>

    <div class="divider">
        o
    </div>

    <button type="button" class="btn-google">
        Continuar con Google
    </button>

    <div class="registro">
        ¿Aún no tienes cuenta?
        <a href="registrar.php" class="btn-nav-login">
            Registrarse
        </a>
    </div>

</form>

</div>

</body>
</html>