<?php
include("connect.php");

$resultados = [];

if (isset($_GET['programa']) && !empty($_GET['programa'])) {
    $programa = $_GET['programa'];

    $stmt = $conexion->prepare("SELECT nombre, apellido, correo, programa, formacion 
                                FROM Tb_usuarios 
                                WHERE id_rol = 2 AND programa = :programa");
    $stmt->bindParam(':programa', $programa);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
