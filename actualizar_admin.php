<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include('conexion.php');
$con = conexion();

$cedula           = $_POST['cedula'];
$primer_nombre    = $_POST['primer_nombre'];
$segundo_nombre   = $_POST['segundo_nombre'];
$primer_apellido  = $_POST['primer_apellido'];
$segundo_apellido = $_POST['segundo_apellido'];
$mail             = $_POST['mail'];
$password         = $_POST['password'];

if (!empty($password)) {
    $sql = "UPDATE administradores SET 
            primer_nombre='$primer_nombre',
            segundo_nombre='$segundo_nombre',
            primer_apellido='$primer_apellido',
            segundo_apellido='$segundo_apellido',
            mail='$mail',
            password='$password'
            WHERE cedula='$cedula'";
} else {
    $sql = "UPDATE administradores SET 
            primer_nombre='$primer_nombre',
            segundo_nombre='$segundo_nombre',
            primer_apellido='$primer_apellido',
            segundo_apellido='$segundo_apellido',
            mail='$mail'
            WHERE cedula='$cedula'";
}

$qr = mysqli_query($con, $sql);

if ($qr) {
    header("Location: index.php");
    exit();
} else {
    echo "Error al actualizar: " . mysqli_error($con);
}
?>