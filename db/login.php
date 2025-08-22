
<?php
session_start(); 

if (isset($_POST["user_login"], $_POST["contraseña"])) {

    $user = $_POST["user_login"];
    $contraseña = $_POST["contraseña"];

    $hash = hash("sha256", $contraseña);

    try {
        $conexion = new PDO("mysql:host=localhost;dbname=DB_examen", "root", "");
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conexion->exec("SET CHARACTER SET utf8");

        $sql = "SELECT * FROM Tb_usuarios WHERE user = :usr AND contraseña = :contra LIMIT 1";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ":usr" => $user,
            ":contra" => $hash
        ]);

        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

          
            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"]     = $usuario["nombre"];
            $_SESSION["programa"]   = $usuario["programa"];
            $_SESSION["rol"]        = $usuario["id_rol"]; 

            
            if ($usuario["id_rol"] == 2) {
                header("Location: inicio.php"); 
            } else {
                header("Location: ver_registros_usuarios.php"); 
            }
            exit;
        } else {
            echo "Usuario o contraseña incorrectos.";
        }
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    } finally {
        $conexion = null;
    }
} else {
    echo "Faltan campos por llenar.";
}
?>
