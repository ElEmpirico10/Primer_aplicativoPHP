<?php 
include ("connect.php");

$id = $_GET["id_usuario"];

$sql = $conexion->query("SELECT nombre, apellido, user, contraseña, correo, programa, formacion FROM Tb_usuarios WHERE id_usuario = $id");


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar datos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

        

           

        <div class="formulario" id="div_actualizar_datos">
            <h3>Actualizar datos del aprendiz</h3>

            
            <?php 

                include ("funcion_actualizar_datos.php");
                while($datos = $sql->fetch(PDO::FETCH_OBJ)){   ?> 

            <form action="funcion_actualizar_datos.php" method="POST">
            <input type="hidden" name="id" value="<?= $_GET["id_usuario"] ?>">
            <label for="nombres">Nombres</label>
            <input type="text" name="nombres" id="nombres" required value="<?= $datos -> nombre ?>">
            <label for="apellidos">Apellidos</label>
            <input type="text" name="apellidos" id="apellidos" required value="<?= $datos -> apellido ?>">
            <label for="user">Usuario</label>
            <input type="text" name="user" id="user" required value="<?= $datos -> user ?>">
            <label for = "contraseña">Contraseña</label>
            <input type="password" name="contraseña" id="contraseña" required>
            <label for = "correo"> Correo</label>
            <input type="email" name="correo" id="correo" required value="<?= $datos -> correo ?>">
            <label for="programa">Programa</label>
            <select class="combo" name="programa" id="programa" required>
                <option value="">---seleccione un programa---</option>
                <option value="ADSO">ADSO</option>
                <option value="Entrenamiento deportivo">Entrenamiento deportivo</option>
                <option value="SST">SST</option>
                <option value="Diseño de interiores">Diseño de interiores</option>
            </select>
            <label for="Formacion">Formacion</label>
            <input type="text" name="Formacion" id="Formacion" required value="<?= $datos -> formacion?>">
            <button type="submit" name="btn_actualizar" value="Ok">Actualizar</button>
            <a href="inicio.php" class = "boton"><button type="button"> Regresar</button></a>
            </form>
        </div>

                <?php }
            ?>

            

</body>
</html>