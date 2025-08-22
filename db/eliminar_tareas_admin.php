<?php

include("connect.php");

    if(!empty ($_GET["id"])){

        $id = $_GET["id"];
        $sql = $conexion->prepare("DELETE FROM Tb_tareas WHERE id = :id");
        $ok = $sql->execute([
            ":id" => $id
        ]);
        if($ok == 1){
            header("Location: ver_tareas_admin.php");
            exit;
        }else{
            echo "No se pudo eliminar";
        }

    }
?>