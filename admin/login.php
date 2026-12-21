<?php
session_start();

if (isset($_SESSION["usuario"])) {
    header("Location: panel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador | Turismo Tarija</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

    <main>
        <section class="contacto">
            <h1>Panel de Administración</h1>
            <p>Ingresa tus datos para acceder al sistema.</p>

            <form action="verificar.php" method="POST">

                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required>

                <label for="clave">Contraseña:</label>
                <input type="password" id="clave" name="clave" required>

                <button type="submit">Iniciar sesión</button>

            </form>

            <p><a href="../index.php">Volver al sitio web</a></p>
        </section>
    </main>

</body>
</html>