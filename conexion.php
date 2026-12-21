<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "turismo_tarija";

$conexion = mysqli_connect($servidor, $usuario, $password, $basedatos);

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4");
?>