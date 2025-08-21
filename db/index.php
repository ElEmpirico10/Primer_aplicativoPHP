<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="style.css">
    <script src="scripts.js"></script>
   
</head>
<body>

    <div class="formulario" id="div_login"> 
             <h1>Login</h1>
            <form action="login.php" method="POST">
            <label for="user_login">User</label>
            <input type="text" name="user_login" id="user_login" required>
            <label for="contraseña">Contraseña</label>
            <input type="password" name="contraseña" id="contraseña_login" required>
            <input type="submit" name="enviando" value="Enviar" class="boton_enviar">
            <a href="#" onclick="mostrar_registro(); return false;">¿No tienes una cuenta? Registrate</a>
            </form>
    </div>
   


    
        <div class="formulario" id="div_registro">
            <h3>Registro de usuario</h3>
            <form action="registrar_nuevo_usuario.php" method="POST">
            <label for="nombres">Nombres</label>
            <input type="text" name="nombres" id="nombres" required>
            <label for="apellidos">Apellidos</label>
            <input type="text" name="apellidos" id="apellidos" required>
            <label for="user">Usuario</label>
            <input type="text" name="user" id="user" required>
            <label for = "correo"> Correo</label>
            <input type="email" name="correo" id="correo" required>
            <label for="contraseña">Contraseña</label>
            <input type="password" name="contraseña" id="contraseña" required>
            <label for="programa">Programa</label>
            <select class="combo" name="programa" id="programa" required>
                <option value="">---seleccione un programa---</option>
                <option value="ADSO">ADSO</option>
                <option value="Entrenamiento deportivo">Entrenamiento deportivo</option>
                <option value="SST">SST</option>
                <option value="Diseño de interiores">Diseño de interiores</option>
            </select>
            <label for="Formacion">Formacion</label>
            <input type="text" name="Formacion" id="Formacion" required>
            <input type="submit" name="enviando" value="Enviar" class="boton_enviar">
            <button type="button" onclick="Regresar();"> Regresar</button>
            </form>
        </div>
   
</body>
</html>
