<?php 
include ("connect.php");

$id = $_GET["id"];

$sql = $conexion->query("SELECT id, titulo, descripcion FROM Tb_tareas WHERE id = $id");


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar tarea</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


    <div class="formulario" id="div_actualizar_datos">
            <h3>Actualizar datos de la tarea</h3>

            
            <?php 

                
                while($datos = $sql->fetch(PDO::FETCH_OBJ)){   ?> 

            <form action="funcion_editar_tarea.php" method="POST">
            <input type="hidden" name="id" value="<?= $_GET["id"] ?>">
            <label for="titulo">Titulo</label>
            <input type="text" name="titulo" id="titulo" required value="<?= $datos -> titulo ?>">
            <label for="descripcion">Descripcion</label>
            <textarea name="descripcion" id="descripcion"></textarea>
            <button type="submit" name="btn_editar" value="Ok">Actualizar</button>
            <a href="ver_tareas_admin.php" class = "boton"><button type="button"> Regresar</button></a>
            </form>
        </div>

                 <?php }
            ?>
</body>
</html>