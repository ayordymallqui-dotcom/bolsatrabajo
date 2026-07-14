<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Conecta Seoane - Iniciar sesión</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body>
<!-- BARRA SUPERIOR -->

<div class="top-bar">
    <div class="top-social">
            <!-- Facebook -->
        <a href="https://www.facebook.com/InstitutoSeoane/"
        target="_blank"
        title="Facebook">
            <i class="fab fa-facebook-f"></i>
        </a>

            <!-- Instagram -->
        <a href="https://www.instagram.com/iestp_seoane/"
        target="_blank"
        title="Instagram">
            <i class="fab fa-instagram"></i>
        </a>
        <a href="https://www.youtube.com/results?search_query=IESTP+Manuel+Seoane+Corrales"
        target="_blank"
        title="YouTube">
            <i class="fab fa-youtube"></i>
        </a>
    </div>

    <div class="top-links">
        <a href="egresado/vacantes.php">Bolsa laboral</a>
        <a href="empresas.php">Empresas</a>
        <a href="contactenos.php">Contacto</a>


    </div>

</div>
<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <img src="img/logo.png" alt="Logo">

        <div class="logo-texto">
            <span>Conecta</span>
            <span>Seoane</span>
        </div>
    </div>
    <div class="nav-links">

        <a href="index.php">Inicio</a>
        <a href="egresado/vacantes.php">Empleos</a>
        <a href="empresas.php">Empresas</a>

        <?php if(isset($_SESSION["id_usuario"])){ ?>

            <a href="egresado/cv.php">Postular CV</a>

        <?php }else{ ?>

            <a href="login.php">Postular CV</a>

        <?php } ?>

        <a href="#creadores">Creadores</a>

        <?php if(!isset($_SESSION["id_usuario"])){ ?>

            <a href="login.php" class="btn-nav-login">
                Iniciar sesión
            </a>

            <a href="registrar.php" class="btn-registrar">
                Registrarse
            </a>

        <?php }else{ ?>

            <div class="perfil">

                <div class="avatar" onclick="abrirMenu()">
                    <?= strtoupper(substr($_SESSION["nombres"],0,1)); ?>
                </div>

                <div class="menu-perfil" id="menuPerfil">

                    <div class="perfil-top">

                        <div class="avatar-grande">
                            <?= strtoupper(substr($_SESSION["nombres"],0,1)); ?>
                        </div>

                        <h3><?= $_SESSION["nombres"]; ?></h3>

                        <p>Conecta Seoane</p>

                    </div>

                    <?php if($_SESSION["id_rol"]==1){ ?>

                        <a href="admin/index.php">
                            🏠 Panel Administrador
                        </a>

                    <?php }elseif($_SESSION["id_rol"]==2){ ?>

                        <a href="egresado/index.php">
                            🏠 Panel del Egresado
                        </a>

                        <a href="egresado/mis_postulaciones.php">
                            📄 Mis Postulaciones
                        </a>

                        <a href="egresado/cv.php">
                            📄 Mi CV
                        </a>

                    <?php }elseif($_SESSION["id_rol"]==3){ ?>

                        <a href="empresa/index.php">
                            🏢 Panel Empresa
                        </a>

                    <?php } ?>

                    <hr>

                    <a class="cerrar" href="logout.php">
                        🚪 Cerrar sesión
                    </a>

                </div>

            </div>

        <?php } ?>

    </div>

    </div>

    </div>



<!-- HERO -->

<section class="hero">

<div class="slider">

<div class="slide active">
<img src="img/banner1.jpeg">
</div>

<div class="slide">
<img src="img/banner2.jpeg">
</div>

<div class="slide">
<img src="img/banner3.jpeg">
</div>

<div class="slide">
<img src="img/banner4.jpeg">
</div>

</div>

<div class="overlay">

    <!-- TODO TU HERO-CONTENT VA AQUÍ -->
    <!-- NO BORRES el buscador ni los textos -->

</div>

<div class="dots">
<span class="dot active"></span>
<span class="dot"></span>
<span class="dot"></span>
<span class="dot"></span>
</div>

</section>
<!-- BENEFICIOS -->

<section class="beneficios">

    <div class="beneficio">

        <h3>Vacantes exclusivas</h3>

        <p>
            Accede a oportunidades laborales
            especialmente para egresados.
        </p>

    </div>

    <div class="beneficio">

        <h3>Perfil destacado</h3>

        <p>
            Crea tu perfil profesional
            y destaca tus habilidades.
        </p>

    </div>

    <div class="beneficio">

        <h3>Empresas aliadas</h3>

        <p>
            Empresas líderes buscan talento
            como el tuyo.
        </p>

    </div>

    <div class="beneficio">

        <h3>Desarrollo profesional</h3>

        <p>
            Encuentra recursos y eventos
            para crecer profesionalmente.
        </p>

    </div>

</section>
<!-- VACANTES -->

<section class="vacantes">

    <div class="vacantes-header">

        <h2>
            Vacantes destacadas
        </h2>

        <a href="#">
            Ver todas las vacantes
        </a>

    </div>

<!-- COMPUTACIÓN E INFORMÁTICA -->
<div class="vacante-card">

    <span class="empresa">TechPerú</span>

    <h3>Soporte Técnico Junior</h3>

    <p>TechPerú Solutions</p>

    <span class="ubicacion">Miraflores, Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 1,800 - S/ 2,500</span>
        <span>🏢 Presencial</span>
        <span>📄 Contrato Indeterminado</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- DISEÑO GRÁFICO -->
<div class="vacante-card">

    <span class="empresa">Pixel Studio</span>

    <h3>Diseñador Gráfico</h3>

    <p>Pixel Studio SAC</p>

    <span class="ubicacion">San Isidro, Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 1,700 - S/ 2,800</span>
        <span>💻 Híbrido</span>
        <span>📄 Contrato a Plazo Fijo</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- ADMINISTRACIÓN -->
<div class="vacante-card">

    <span class="empresa">Corporación Andina</span>

    <h3>Asistente Administrativo</h3>

    <p>Corporación Andina</p>

    <span class="ubicacion">La Molina, Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 1,800 - S/ 2,600</span>
        <span>🏢 Presencial</span>
        <span>📄 Contrato Indeterminado</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- CONTABILIDAD -->
<div class="vacante-card">

    <span class="empresa">Contaflex</span>

    <h3>Asistente Contable</h3>

    <p>Contaflex Consultores</p>

    <span class="ubicacion">Lince, Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 2,000 - S/ 3,000</span>
        <span>🏢 Presencial</span>
        <span>📄 Contrato Indeterminado</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- ENFERMERÍA TÉCNICA -->
<div class="vacante-card">

    <span class="empresa">Clínica San Pablo</span>

    <h3>Técnico en Enfermería</h3>

    <p>Clínica San Pablo</p>

    <span class="ubicacion">Surco, Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 2,200 - S/ 3,500</span>
        <span>🏥 Presencial</span>
        <span>📄 Contrato Indeterminado</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- DESARROLLO DE SISTEMAS -->
<div class="vacante-card">

    <span class="empresa">InnovaTech</span>

    <h3>Programador Web Junior</h3>

    <p>InnovaTech Perú</p>

    <span class="ubicacion">San Borja, Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 2,500 - S/ 4,000</span>
        <span>💻 Remoto</span>
        <span>📄 Contrato Indeterminado</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- ELECTRÓNICA INDUSTRIAL -->
<div class="vacante-card">

    <span class="empresa">Electro Perú</span>

    <h3>Técnico Electrónico</h3>

    <p>Electro Perú SAC</p>

    <span class="ubicacion">Ate, Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 2,300 - S/ 3,800</span>
        <span>🏭 Presencial</span>
        <span>📄 Contrato Indeterminado</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- COMPUTACIÓN -->
<div class="vacante-card">

    <span class="empresa">Net Solutions</span>

    <h3>Operador de Mesa de Ayuda</h3>

    <p>Net Solutions</p>

    <span class="ubicacion">Cercado de Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 1,700 - S/ 2,400</span>
        <span>💻 Híbrido</span>
        <span>📄 Contrato a Plazo Fijo</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- DISEÑO -->
<div class="vacante-card">

    <span class="empresa">Creativa Agency</span>

    <h3>Diseñador Publicitario</h3>

    <p>Creativa Agency</p>

    <span class="ubicacion">Barranco, Lima</span>

    <div class="detalles-vacante">
        <span>💰 S/ 2,000 - S/ 3,200</span>
        <span>💻 Híbrido</span>
        <span>📄 Contrato por Proyecto</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

<!-- ADMINISTRACIÓN -->
<div class="vacante-card">

    <span class="empresa">Logística Express</span>

    <h3>Coordinador Administrativo</h3>

    <p>Logística Express SAC</p>

    <span class="ubicacion">Callao</span>

    <div class="detalles-vacante">
        <span>💰 S/ 2,500 - S/ 4,000</span>
        <span>🏢 Presencial</span>
        <span>📄 Contrato Indeterminado</span>
    </div>

    <button class="btn-postular">Postular Ahora</button>

</div>

        <!-- TARJETA -->



    </div>

</section>

<!-- CHAT BOX -->
<div class="chat-float" onclick="abrirChat()">
    <i class="fas fa-robot"></i>
</div>

<div class="chat-box" id="chatBox">

    <div class="chat-header">
        🤖 Asistente Conecta Seoane
    </div>

    <div class="chat-body" id="chatBody">

        <div id="mensajes">

            <div class="mensaje-bot">
                👋 Bienvenido a Conecta Seoane
                <br><br>
                Seleccione una opción:
            </div>

        </div>

        <div class="opciones-chat">

            <button onclick="opcionBot('carreras')">🎓 Carreras</button>

            <button onclick="opcionBot('egresado')">👨‍🎓 Egresados</button>

            <button onclick="opcionBot('correo')">📧 Correo</button>

            <button onclick="opcionBot('vacantes')">💼 Vacantes</button>

            <button onclick="opcionBot('contacto')">📞 Contacto</button>

        </div>

    </div>

</div>
<script>

function abrirChat(){
    let chat = document.getElementById("chatBox");
    if(chat.style.display=="block"){
        chat.style.display="none";
    }else{
        chat.style.display="block";
    }
}

function opcionBot(opcion){

    let mensajes = document.getElementById("mensajes");

    let respuesta = "";

    switch(opcion){

        case "carreras":
            respuesta = `
            🎓 Carreras disponibles:<br><br>

            • Computación e Informática<br>
            • Contabilidad<br>
            • Enfermería Técnica<br>
            • Administración de Empresas<br>
            • Diseño Gráfico<br>
            • Desarrollo de Sistemas<br>
            • Electrónica Industrial
            `;
            break;

        case "egresado":
            respuesta = `
            👨‍🎓 Si eres egresado puedes registrarte y postular a todas las vacantes disponibles.
            `;
            break;

        case "correo":
            respuesta = `
            📧 ¿Tienes problemas con tu correo institucional?<br><br>

            Comunícate con soporte:<br>
            soporte@conectaseoane.com
            `;
            break;

        case "vacantes":
            respuesta = `
            💼 Puedes revisar las vacantes destacadas en la página principal y postular con tu CV.
            `;
            break;

        case "contacto":
            respuesta = `
            📞 Atención al usuario:<br><br>

            Teléfono: (01) 555-5555<br>
            Correo: informes@conectaseoane.com
            `;
            break;
    }

    mensajes.innerHTML += `
        <div class="mensaje-bot">
            ${respuesta}
        </div>
    `;

    mensajes.scrollTop = mensajes.scrollHeight;
}

</script>
<script>
</script>
    

<!--Creadores-->
<section id="creadores">

    <h1>Nuestros Creadores</h1>

    <div class="contenedor-creadores">
        <div class="persona">
            <img src="img/persona1.jpg" alt="">
            <h2>ARACELI SANCHEZ CARDENAS</h2>
            <P>Base de datos y diseño</P>
        </div>

        <div class="persona">
            <img src="img/persona2.webp" alt="">
            <h2>YORDY MALLQUI GOMEZ</h2>
            <P>Diseño Web y programación</P>
        </div>

    </div>

</section>
<a
href="https://wa.me/51944842053"
class="whatsapp"
target="_blank">

    <i class="fab fa-whatsapp"></i>
</a>
<!-- FOOTER -->
<footer class="footer">
    <div class="footer-container">
        <!-- Dirección -->
        <div class="footer-col">
            <h3>DIRECCIÓN</h3>
            <p>
                Av. Fernando Wiesse Cdra. 44
                <br>
                San Juan de Lurigancho
                <br>
                Lima
            </p>
            <p>
                ☎ +51 944 842 053
            </p>
            <p>
                ✉ mesadepartes@seoane.edu.pe
            </p>
            <div class="footer-redes">
                <a href="https://www.facebook.com/InstitutoSeoane/" target="_blank">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.instagram.com/iestp_seoane/" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>
        <!-- Horarios -->
        <div class="footer-col">
            <h3>HORARIOS</h3>
            <p>
                Clases:
                <br>
                Lunes a Viernes
            </p>
            <p>
                Mañana:
                07:30 - 12:30
            </p>
            <p>
                Noche:
                17:30 - 22:00
            </p>
            <br>
            <strong>
                Oficina
            </strong>
            <p>
                Lunes a Viernes
                <br>
                09:00 - 21:00
            </p>
        </div>
        <!-- Mapa -->
        <div class="footer-col">
            <h3>UBICACIÓN</h3>
            <iframe
            src="https://www.google.com/maps?q=Instituto+Superior+Tecnol%C3%B3gico+Manuel+Seoane+Corrales&output=embed">
            </iframe>
        </div>
    </div>
    <div class="footer-copy">

        © 2026 Conecta Seoane |
        Bolsa de Trabajo para Egresados del
        IESTP Manuel Seoane Corrales

    </div>

</footer>

...

<script>

function abrirMenu(){

let menu=document.getElementById("menuPerfil");

menu.style.display=(menu.style.display=="block")?"none":"block";

}

window.onclick=function(e){

if(!e.target.closest(".perfil")){

let menu=document.getElementById("menuPerfil");

if(menu){
menu.style.display="none";
}

}

}

</script>
<script>

const slides=document.querySelectorAll(".slide");
const dots=document.querySelectorAll(".dot");

let actual=0;

function mostrar(n){

slides.forEach(s=>s.classList.remove("active"));
dots.forEach(d=>d.classList.remove("active"));

slides[n].classList.add("active");
dots[n].classList.add("active");

actual=n;

}

setInterval(()=>{

actual++;

if(actual>=slides.length){
actual=0;
}

mostrar(actual);

},5000);

dots.forEach((dot,i)=>{

dot.onclick=()=>mostrar(i);

});

</script>
</body>
</html>
