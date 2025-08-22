<?php
include("connect.php");


if (isset($_POST["nombres"], $_POST["apellidos"], $_POST["user"], $_POST["contraseña"], $_POST["correo"], $_POST["programa"], $_POST["Formacion"])) {
    
    $nombres = $_POST["nombres"];
    $apellidos = $_POST["apellidos"];
    $user = $_POST["user"];
    $contraseña = $_POST["contraseña"];
    $correo = $_POST["correo"];
    $programa = $_POST["programa"];
    $formacion = $_POST["Formacion"];

    
    $hash = hash("sha256", $contraseña);

    try {
        $sql = "INSERT INTO Tb_usuarios (nombre, apellido, user, contraseña, correo, programa, formacion, id_rol)
                VALUES (:nom, :ape, :usr, :contra, :correo, :progr, :form, 2)";

        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            ":nom" => $nombres,
            ":ape" => $apellidos,
            ":usr" => $user,
            ":contra" => $hash,
            ":correo" => $correo,
            ":progr" => $programa,
            ":form" => $formacion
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
