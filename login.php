<?php
session_start();
if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include('conexion.php');
    $con = conexion();

    $mail = $_POST['mail'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM administradores WHERE mail='$mail' AND password='$password'";
    $qr = mysqli_query($con, $sql);

    if (mysqli_num_rows($qr) == 1) {
        $row = mysqli_fetch_array($qr);
        $_SESSION['admin'] = $row['mail'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Veterinaria</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="form-container">
    <h2>Iniciar Sesión</h2>
    <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="login.php">
        <input type="email" name="mail" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="submit" value="Ingresar">
    </form>
</div>
</body>
</html>