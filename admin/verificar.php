<?php
session_start();

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $clave = $_POST["clave"];

    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) == 1) {

        $fila = mysqli_fetch_assoc($resultado);

        if (password_verify($clave, $fila["clave"])) {

            $_SESSION["usuario"] = $fila["usuario"];
            $_SESSION["nombre"] = $fila["nombre"];

            header("Location: panel.php");
            exit();

        } else {
            echo "Contraseña incorrecta. <a href='login.php'>Intentar nuevamente</a>";
        }

    } else {
        echo "Usuario no encontrado. <a href='login.php'>Intentar nuevamente</a>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    header("Location: login.php");
    exit();
}
?>