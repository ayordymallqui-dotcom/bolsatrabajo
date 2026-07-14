<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 2) {
    header("Location: ../login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

if(isset($_FILES["cv"])){

    $archivo = $_FILES["cv"];

    // Solo PDF
    $extension = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));

    if($extension != "pdf"){

        die("Solo se permiten archivos PDF.");

    }

    // Nombre único
    $nombre = time() . "_" . $id_usuario . ".pdf";

    $ruta = "../uploads/" . $nombre;

    if(move_uploaded_file($archivo["tmp_name"], $ruta)){

        // ¿Ya tiene un CV?
        $consulta = "SELECT * FROM cvs WHERE id_usuario=?";
        $stmt = mysqli_prepare($conexion,$consulta);
        mysqli_stmt_bind_param($stmt,"i",$id_usuario);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($resultado)>0){

            $sql="UPDATE cvs SET archivo=?, fecha_subida=NOW() WHERE id_usuario=?";

            $stmt=mysqli_prepare($conexion,$sql);
            mysqli_stmt_bind_param($stmt,"si",$nombre,$id_usuario);

        }else{

            $sql="INSERT INTO cvs(id_usuario,archivo) VALUES(?,?)";

            $stmt=mysqli_prepare($conexion,$sql);
            mysqli_stmt_bind_param($stmt,"is",$id_usuario,$nombre);

        }

        mysqli_stmt_execute($stmt);

        header("Location: cv.php");
        exit;

    }else{

        echo "Error al subir el archivo.";

    }

}
?>