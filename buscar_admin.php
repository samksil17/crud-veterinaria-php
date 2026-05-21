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
    <title>Buscar Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="form-container">
    <h2>Buscar Administrador por Cédula</h2>
    <form method="GET" action="editar_admin.php">
        <input type="text" name="cedula" placeholder="Ingresa la cédula" required>
        <input type="submit" value="Buscar">
    </form>
    <a href="index.php">← Volver</a>
</div>
</body>
</html>