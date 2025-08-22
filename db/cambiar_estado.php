<?php
session_start();
include("connect.php");


if (isset($_GET['id']) && isset($_GET['estado'])) {
    $id = $_GET['id'];
    $nuevo_estado = $_GET['estado'];

    
    if ($nuevo_estado === 'Si' || $nuevo_estado === 'No') {
        
        $sql = $conexion->prepare("UPDATE Tb_tareas SET disponible = :estado WHERE id = :id");
        $sql->bindParam(':estado', $nuevo_estado);
        $sql->bindParam(':id', $id, PDO::PARAM_INT);

        if ($sql->execute()) {
            
            header("Location: ver_tareas_admin.php");
            exit();
        } else {
            echo "Error al actualizar el estado.";
        }
    } else {
        echo "Estado no válido.";
    }
} else {
    echo "Faltan parámetros.";
}
?>
