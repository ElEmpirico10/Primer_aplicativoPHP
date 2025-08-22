<?php

include("connect.php");

    if(!empty ($_POST ["btn_editar"])){
        if(!empty ($_POST["titulo"]) and !empty($_POST["descripcion"])){

            $id = $_POST["id"];
            $titulo=$_POST["titulo"];
            $descripcion=$_POST["descripcion"];
            


            


            $sql = $conexion->prepare("UPDATE Tb_tareas
            SET titulo = :tit,
                descripcion = :des
            WHERE id = :id");

        $ok = $sql->execute([
            ":tit"   => $titulo,
            ":des"   => $descripcion,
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