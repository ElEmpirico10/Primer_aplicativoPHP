<?php

  session_start();
  include ("connect.php");

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet" href="../bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/49aabdedab.js" crossorigin="anonymous"></script>
    <script src="scripts.js"></script>

</head>
<body>

<div class="d-flex justify-content-center align-items-center">
<a href="estadisticas.php" class="btn btn-primary mb-3 mx-auto my-5">
  <i class="fa-solid fa-chart-column"></i> Ver estadísticas
</a>
</div>
     <table class="table table-sm table-bordered w-75 my-5 mx-auto">
    
        <thead class="table-info m-auto">
        <?php 

          include ("connect.php");
          include ("funcion_eliminar_registros.php");

        ?>

          <tr>
            <th scope="col">Nombres</th>
            <th scope="col">Apellidos</th>
            <th scope="col">Correo</th>
            <th scope="col">Programa</th>
            <th scope="col">Formacion</th>
            <th scape="col"></th>
          </tr>
        </thead>
        <tbody>


<?php
  include ("connect.php");

  $sql = $conexion->query("SELECT id_usuario,nombre, apellido, correo, programa, formacion FROM Tb_usuarios WHERE id_rol = 2");

  while($datos = $sql->fetch(PDO::FETCH_OBJ)){ 

?>
    
    <tr>
            <td><?= $datos -> nombre ?></td>
            <td><?= $datos -> apellido ?></td>
            <td><?= $datos -> correo ?></td>
            <td><?= $datos -> programa ?></td>
            <td><?= $datos -> formacion ?></td>
            <td>
                <a href="actualizar_datos.php?id_usuario=<?= $datos -> id_usuario ?>" class="btn btn-warning"><i class="fa-solid fa-user-pen"></i></a>
                <a  href="inicio.php?id_usuario=<?= $datos -> id_usuario ?>" class="btn btn-danger" onclick= "return eliminar();"><i class="fa-solid fa-trash"></i></a>
            </td>

          </tr>
  <?php }
      ?>
        
          
        </tbody>
      </table>

     


     

        <div class="text-center mt-4">
             <a href="ver_tareas_admin.php" class="btn btn-secondary">
                 Ver tareas
             </a>
             <a href="admin_tareas.php" class="btn btn-secondary">
                 Crear tareas
             </a>
        </div>

         <div class="text-center mt-4">
             <a href="index.php" class="btn btn-secondary">
                 <i class="fa-solid fa-arrow-left"></i> Cerrar sesion
             </a>
        </div>

      <script src="../bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>