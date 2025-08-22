<?php
try {
    $conexion = new PDO("mysql:host=localhost;dbname=DB_examen", "root", "");

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conexion->exec("SET CHARACTER SET utf8");
    
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
