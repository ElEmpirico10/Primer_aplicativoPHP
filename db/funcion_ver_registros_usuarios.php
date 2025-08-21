<?php
include("connect.php");
session_start(); 

function obtenerUsuarios($conexion) {
    try {
       
        $programaSesion = $_SESSION["programa"];

        
        $sql = "SELECT nombre, apellido, programa, formacion FROM Tb_usuarios WHERE programa = :programa AND id_rol = 1";  
        $stmt = $conexion->prepare($sql);
        $stmt->execute([":programa" => $programaSesion]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>


