<?php
include("connect.php");


if (isset($_POST["titulo"], $_POST["descripcion"])) {
    
    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];
  

    try {
        $sql = "INSERT INTO Tb_tareas(titulo, descripcion)
                VALUES (:tit, :des)";

        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            ":tit" => $titulo,
            ":des" => $descripcion,
            
        ]);

        header("Location: inicio.php");
        
    } catch (PDOException $e) {
        die("Error en el registro: " . $e->getMessage());
    } finally {
        $conexion = null; 
    }
} else {
    echo " Faltan campos por llenar.";
}
?>
