<?php include("./header.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario</title>
</head>
<body>
    <h1>Agregar Usuario</h1>
    <form method="POST" action="./logica/create.php">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br>
        <label>Email:</label>
        <input type="email" name="email" required><br>
        <label>Teléfono:</label>
        <input type="text" name="telefono" required><br>
        <button class="btn waves-effect waves-light blue" type="submit" name="agregar">
                Agregar Usuario <i class="material-icons right">send</i> <!-- Icono de enviar -->
            </button>
    </form>
    <br>
    <button class="btn blue lighten-1" type="button" onclick="window.location.href='./index.php'">
                Regresar a Inicio
    </button>
</body>
</html>