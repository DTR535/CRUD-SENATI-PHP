<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado</title>
</head>
<body>
    <h1>Listado de Usuarios</h1>

    <table border=1>
        <tr>
            <td>Id</td>
            <td>Name</td>
            <td>LastName</td>
        </tr>
        <?php foreach ($users as $users) {?>
            <tr>
                <td><?= $users['id']; ?></td>
                <td><?= $users['name']; ?></td>
                <td><?= $users['lastname']; ?></td>
                <td> Editar | eliminar </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>