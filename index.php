<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include('conexion.php');
$con = conexion();

$sql = "SELECT * FROM administradores WHERE mail='{$_SESSION['admin']}'";
$qr_sesion = mysqli_query($con, $sql);
$admin_sesion = mysqli_fetch_array($qr_sesion);

$sql2 = "SELECT * FROM administradores";
$qr = mysqli_query($con, $sql2);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Administradores - Veterinaria</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="tabla-container">
    <h2>Bienvenido, <?= $admin_sesion['primer_nombre'] ?> | <a href="logout.php">Cerrar sesión</a></h2>
    <a href="crear_admin.php">+ Crear Administrador</a>
    <h3>Lista de Administradores</h3>
    <table>
        <thead>
            <tr>
                <th>Cédula</th>
                <th>Primer Nombre</th>
                <th>Segundo Nombre</th>
                <th>Primer Apellido</th>
                <th>Segundo Apellido</th>
                <th>Mail</th>
                <th>Editar</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_array($qr)): ?>
            <tr>
                <td><?= $row['cedula'] ?></td>
                <td><?= $row['primer_nombre'] ?></td>
                <td><?= $row['segundo_nombre'] ?></td>
                <td><?= $row['primer_apellido'] ?></td>
                <td><?= $row['segundo_apellido'] ?></td>
                <td><?= $row['mail'] ?></td>
                <td><a href="editar_admin.php?cedula=<?= $row['cedula'] ?>">Editar</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>