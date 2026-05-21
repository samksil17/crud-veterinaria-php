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

$cedula = $_GET['cedula'];

$sql = "SELECT * FROM administradores WHERE cedula='$cedula'";
$qr  = mysqli_query($con, $sql);
$row = mysqli_fetch_array($qr);

if (!$row) {
    echo "Administrador no encontrado.";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="form-container">
    <h2>Editar Administrador</h2>
    <form method="POST" action="actualizar_admin.php">
        <input type="hidden" name="cedula" value="<?= $row['cedula'] ?>">
        <input type="text" name="primer_nombre"    value="<?= $row['primer_nombre'] ?>"    placeholder="Primer Nombre" required>
        <input type="text" name="segundo_nombre"   value="<?= $row['segundo_nombre'] ?>"   placeholder="Segundo Nombre">
        <input type="text" name="primer_apellido"  value="<?= $row['primer_apellido'] ?>"  placeholder="Primer Apellido" required>
        <input type="text" name="segundo_apellido" value="<?= $row['segundo_apellido'] ?>" placeholder="Segundo Apellido">
        <input type="email" name="mail"            value="<?= $row['mail'] ?>"             placeholder="Mail" required>
        <input type="password" name="password" placeholder="Nueva contraseña (dejar vacío para no cambiar)">
        <input type="submit" value="Actualizar">
    </form>
    <a href="index.php">← Volver</a>
</div>
</body>
</html>