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
    
<h1 class="text-center my-5">TAREAS DISPONIBLES</h1>



<table class="table table-sm table-bordered w-75 my-5 mx-auto">
    
        <thead class="table-info m-auto">

          <tr>
            <th scope="col">Titulo</th>
            <th scope="col">Descripcion</th>
            <th scope="col">Disponible</th>
            <th scope="col"></th>
            <th scope="col"></th>
          </tr>
        </thead>
        <tbody>


<?php
  include ("connect.php");

  $sql = $conexion->query("SELECT id, titulo, descripcion, disponible FROM Tb_tareas WHERE disponible = 'Si'");

  while($datos = $sql->fetch(PDO::FETCH_OBJ)){ 

?>
    
    <tr>
            <td><?= $datos -> titulo ?></td>
            <td><?= $datos -> descripcion ?></td>
            <td><?= $datos -> disponible ?></td>
            <td>
                <a href="editar_tarea.php?id=<?= $datos -> id ?>" class="btn btn-warning"><i class="fa-solid fa-user-pen"></i></a>
                <a  href="eliminar_tareas_admin.php?id=<?= $datos -> id ?>" class="btn btn-danger" onclick= "return eliminar();"><i class="fa-solid fa-trash"></i></a>
            </td>
            <td>
    <?php if ($datos -> disponible == 'SI') { ?>
        <a  href="cambiar_estado.php?id=<?= $datos->id ?>&estado=No" class="btn btn-success">Completar tarea</a>
    <?php } else { ?>
        <a href="cambiar_estado.php?id=<?= $datos->id ?>&estado=Si"> Activar</a>
    <?php }
     ?>
</td>
          </tr>

  <?php }
      ?>
        
          
        </tbody>
      </table>






      <h1 class="text-center my-5">TAREAS COMPLETADAS</h1>



<table class="table table-sm table-bordered w-75 my-5 mx-auto">
    
        <thead class="table-info m-auto">

          <tr>
            <th scope="col">Titulo</th>
            <th scope="col">Descripcion</th>
            <th scope="col">Disponible</th>
            <th scope="col"></th>
          </tr>
        </thead>
        <tbody>


<?php
  include ("connect.php");

  $sql = $conexion->query("SELECT id, titulo, descripcion, disponible FROM Tb_tareas WHERE disponible = 'No'");

  while($datos = $sql->fetch(PDO::FETCH_OBJ)){ 

?>
    
    <tr>
            <td><?= $datos -> titulo ?></td>
            <td><?= $datos -> descripcion ?></td>
            <td><?= $datos -> disponible ?></td>
            
            <td>
    <a  class="btn btn-success">Tarea finalizada</a>
</td>

          </tr>

  <?php }
      ?>
        
          
        </tbody>
      </table>

     
      <div class="text-center mt-4">
             <a href="inicio.php" class="btn btn-secondary">
                Volver
             </a>   
        </div>


      

        

      <script src="../bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>