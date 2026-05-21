<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include('conexion.php');
$con = conexion();

$primer_nombre    = $_POST['primer_nombre'];
$segundo_nombre   = $_POST['segundo_nombre'];
$primer_apellido  = $_POST['primer_apellido'];
$segundo_apellido = $_POST['segundo_apellido'];
$cedula           = $_POST['cedula'];
$mail             = $_POST['mail'];
$password         = $_POST['password'];

$sql = "INSERT INTO administradores (primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, cedula, mail, password)
        VALUES ('$primer_nombre','$segundo_nombre','$primer_apellido','$segundo_apellido','$cedula','$mail','$password')";

$qr = mysqli_query($con, $sql);

if ($qr) {
    header("Location: index.php");
    exit();
} else {
    echo "Error al guardar: " . mysqli_error($con);
}
?>