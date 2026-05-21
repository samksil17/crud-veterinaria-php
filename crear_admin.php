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
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crear Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="form-container">
    <h2>Crear Administrador</h2>
    <form method="POST" action="insertar_admin.php">
        <input type="text" name="primer_nombre" placeholder="Primer Nombre" required>
        <input type="text" name="segundo_nombre" placeholder="Segundo Nombre">
        <input type="text" name="primer_apellido" placeholder="Primer Apellido" required>
        <input type="text" name="segundo_apellido" placeholder="Segundo Apellido">
        <input type="text" name="cedula" placeholder="Cédula" required>
        <input type="email" name="mail" placeholder="Mail" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Guardar">
    </form>
    <a href="index.php">← Volver</a>
</div>
</body>
</html>

