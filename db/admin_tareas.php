<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tareas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


    <div class="formulario" id="div_admin_tareas"> 
             <h1>Subir tareas</h1>
            <form action="funcion_admin_tareas.php" method="POST">
            <label for="titulo">Titulo</label>
            <input type="text" name="titulo" id="titulo" required>
            <label for="descripcion">Descripcion</label>
            <textarea name="descripcion" id="descripcion"></textarea>
            <input type="submit" name="enviando" value="Enviar" class="boton_enviar">
            </form>
    </div>

    
</body>
</html>