<?php

include("connect.php");

    if(!empty ($_POST ["btn_actualizar"])){
        if(!empty ($_POST["nombres"]) and !empty($_POST["apellidos"]) and !empty($_POST["user"]) and !empty($_POST["contraseña"]) and !empty($_POST["correo"]) 
        and !empty($_POST["programa"]) and !empty($_POST["Formacion"])){

            $id = $_POST["id"];
            $nombres=$_POST["nombres"];
            $apellidos=$_POST["apellidos"];
            $user=$_POST["user"];
            $contraseña=$_POST["contraseña"];
            $correo=$_POST["correo"];
            $programa=$_POST["programa"];
            $formacion=$_POST["Formacion"];


            $hash = hash("sha256", $contraseña);


            $sql = $conexion->prepare("UPDATE Tb_usuarios 
            SET nombre = :nom,
                apellido = :ape,
                user = :usr,
                contraseña = :contra,
                correo = :corr,
                programa = :prog,
                formacion = :form
            WHERE id_usuario = :id");

        $ok = $sql->execute([
            ":nom"   => $nombres,
            ":ape"   => $apellidos,
            ":usr"   => $user,
            ":contra"=> $hash,
            ":corr"  => $correo,
            ":prog"  => $programa,
            ":form"  => $formacion,
            ":id"    => $id
        ]);
            if($ok == 1){
                header("Location: inicio.php");
            }else{
                echo "datos no actualizados";
            }
    }else{
        echo"campos vacios";
    }

}

?>