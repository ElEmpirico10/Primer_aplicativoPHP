<?php

include("connect.php");

    if(!empty ($_GET["id_usuario"])){

        $id = $_GET["id_usuario"];
        $sql = $conexion->prepare("DELETE FROM Tb_usuarios WHERE id_usuario = :id");
        $ok = $sql->execute([
            ":id" => $id
        ]);
        if($ok == 1){
            header("Location: inicio.php");
            exit;
        }else{
            echo "No se pudo eliminar";
        }

    }
?>