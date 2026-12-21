<?php
$servidor = "localhost";
$usuario = "turismo_app";
$password = "TarijaWeb2026#";
$basedatos = "turismo_tarija";

$conexion = mysqli_connect($servidor, $usuario, $password, $basedatos);

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4");
?>
