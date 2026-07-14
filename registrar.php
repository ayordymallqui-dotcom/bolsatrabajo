<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registrarse</title>

<link rel="stylesheet" href="registrar.css">

</head>

<body>

<div class="contenido">

<form class="card" action="guardar_usuario.php" method="POST">

    <div class="card-titulo">
        Registrarse
    </div>

    <div class="card-sub">
        Crea una cuenta para acceder a miles de ofertas de empleo
    </div>

    <?php
    if(isset($_GET["error"])){

        $mensaje="";

        switch($_GET["error"]){

            case "correo":
                $mensaje="Solo se permiten correos institucionales @seoane.edu.pe.";
                break;

            case "coinciden":
                $mensaje="Las contraseñas no coinciden.";
                break;

            case "password":
                $mensaje="La contraseña debe tener mínimo 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.";
                break;

            case "registrado":
                $mensaje="Este correo ya está registrado.";
                break;

            default:
                $mensaje="Ocurrió un error al registrar el usuario.";
                break;
        }

        echo "<div class='mensaje-error'>$mensaje</div>";
    }

    if(isset($_GET["registro"]) && $_GET["registro"]=="ok"){
        echo "<div class='mensaje-exito'>Usuario registrado correctamente. Ahora puedes iniciar sesión.</div>";
    }
    ?>

    <div class="campo">
        <label>Nombres</label>
        <input
            type="text"
            name="nombres"
            placeholder="Ingrese su nombre"
            required>
    </div>

    <div class="campo">
        <label>Apellidos</label>
        <input
            type="text"
            name="apellidos"
            placeholder="Ingrese sus apellidos"
            required>
    </div>

    <div class="campo">
        <label>Correo electrónico</label>
        <input
            type="email"
            name="correo"
            placeholder="correo@seoane.edu.pe"
            required>
    </div>

    <div class="campo">
        <label>Contraseña</label>

        <div class="password-box">

            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                required
                minlength="8"
                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$"
                title="Debe tener mínimo 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.">

            <span class="ojo" onclick="mostrarPassword('password', this)">👁</span>

        </div>
    </div>

    <div class="campo">
        <label>Confirmar contraseña</label>

        <div class="password-box">

            <input
                type="password"
                id="confirmar_password"
                name="confirmar_password"
                placeholder="••••••••"
                required>

            <span class="ojo" onclick="mostrarPassword('confirmar_password', this)">👁</span>

        </div>
    </div>

    <button type="submit" class="btn-ingresar">
        Registrarse
    </button>

    <div class="divider">
        o
    </div>

    <button type="button" class="btn-google">
        Continuar con Google
    </button>

</form>

</div>

<script>

function mostrarPassword(id, boton){

    let input=document.getElementById(id);

    if(input.type==="password"){

        input.type="text";
        boton.innerHTML="🙈";

    }else{

        input.type="password";
        boton.innerHTML="👁";

    }

}

</script>

</body>
</html>