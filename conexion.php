<?php
function conexion() {
    $host = "localhost";
    $user = "root";
    $password = "";
    $bd = "veterinaria_db";

    $connect = mysqli_connect($host, $user, $password);
    mysqli_select_db($connect, $bd);

    return $connect;
}
?>