<?php
include("funcion_estadisticas.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

    <h2 class="text-center mb-4">Estadísticas por Programa</h2>

    
    <form method="GET" action="estadisticas.php" class="text-center mb-4">
        <select class="form-select w-50 mx-auto mb-3" name="programa" id="programa" required>
            <option value="">--- Seleccione un programa ---</option>
            <option value="ADSO" <?= (isset($_GET['programa']) && $_GET['programa']=="ADSO") ? "selected" : "" ?>>ADSO</option>
            <option value="Entrenamiento deportivo" <?= (isset($_GET['programa']) && $_GET['programa']=="Entrenamiento deportivo") ? "selected" : "" ?>>Entrenamiento deportivo</option>
            <option value="SST" <?= (isset($_GET['programa']) && $_GET['programa']=="SST") ? "selected" : "" ?>>SST</option>
            <option value="Diseño de interiores" <?= (isset($_GET['programa']) && $_GET['programa']=="Diseño de interiores") ? "selected" : "" ?>>Diseño de interiores</option>
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i> Ver estudiantes
        </button>
    </form>

    
    <?php if (!empty($resultados)) : ?>
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Programa</th>
                    <th>Formación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultados as $fila) : ?>
                    <tr>
                        <td><?= htmlspecialchars($fila['nombre']) ?></td>
                        <td><?= htmlspecialchars($fila['apellido']) ?></td>
                        <td><?= htmlspecialchars($fila['correo']) ?></td>
                        <td><?= htmlspecialchars($fila['programa']) ?></td>
                        <td><?= htmlspecialchars($fila['formacion']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif (isset($_GET['programa'])) : ?>
        <div class="alert alert-warning text-center">
            No hay estudiantes registrados en este programa.
        </div>
        <?php endif; ?>

        <div class="text-center mt-4">
             <a href="inicio.php" class="btn btn-secondary">
                 <i class="fa-solid fa-arrow-left"></i> Volver
             </a>
        </div>
    
        <script src="../bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
