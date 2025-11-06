<?php  include ("./header.php")  ?>
<?php
include('./logica/db.php');
$consulta= "SELECT * FROM usuarios";
$result = $conn->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios</title>
</head>
<body>
    <h1>Lista</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['telefono']; ?></td>
            <td>
                <a href="./logica/update.php?id=<?php echo $row['id']; ?>"class='btn-small waves-effect waves-light orange'>
                    Editar <i class='material-icons left'>edit</i>
                </a>
                <a href="./logica/delete.php?id=<?php echo $row['id']; ?>"class='btn-small waves-effect waves-light red' onclick='return confirm(\"¿Está seguro de eliminar este usuario?\")'>
                    Eliminar <i class='material-icons left'>delete</i>
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php  include ("./footer.php")  ?>