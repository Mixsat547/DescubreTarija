<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$sql = "SELECT * FROM consultas ORDER BY fecha DESC";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error al consultar los mensajes: " . mysqli_error($conexion));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas de visitantes | Administración</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="admin-layout">
<?php include("includes/sidebar.php"); ?>
<div class="admin-content">

    <main>
        <section class="contacto">

            <h1>Consultas de visitantes</h1>

            <p>Desde aquí puedes revisar los mensajes enviados mediante el formulario de contacto.</p>

            <p>
                <a href="panel.php">Volver al panel de administración</a>
            </p>

            <hr>

            <?php if (mysqli_num_rows($resultado) > 0) { ?>

                <h2>Mensajes recibidos</h2>

                <?php while ($consulta = mysqli_fetch_assoc($resultado)) { ?>

                    <div class="opciones-admin">

                        <h3>Consulta N.º <?php echo $consulta["id"]; ?></h3>

                        <p>
                            <strong>Nombre:</strong>
                            <?php echo htmlspecialchars($consulta["nombres"] . " " . $consulta["apellido_paterno"] . " " . $consulta["apellido_materno"]); ?>
                        </p>

                        <p>
                            <strong>Correo:</strong>
                            <?php echo htmlspecialchars($consulta["correo"]); ?>
                        </p>

                        <p>
                            <strong>Teléfono:</strong>
                            <?php echo htmlspecialchars($consulta["telefono"] ?? "-"); ?>
                        </p>

                        <p>
                            <strong>Motivo:</strong>
                            <?php echo htmlspecialchars($consulta["motivo"]); ?>
                        </p>

                        <p>
                            <strong>Medio de contacto preferido:</strong>
                            <?php echo htmlspecialchars($consulta["medio"]); ?>
                        </p>

                        <p>
                            <strong>Fecha:</strong>
                            <?php echo date("d/m/Y H:i", strtotime($consulta["fecha"])); ?>
                        </p>

                        <p>
                            <strong>Mensaje:</strong><br>
                            <?php echo nl2br(htmlspecialchars($consulta["mensaje"])); ?>
                        </p>

                        <p>
                            <strong>Aceptó las condiciones:</strong>
                            <?php echo $consulta["acepto"] ? "Sí" : "No"; ?>
                        </p>

                    </div>

                    <hr>

                <?php } ?>

            <?php } else { ?>

                <p>Todavía no hay consultas registradas.</p>

            <?php } ?>

        </section>
    </main>

</div>
</div>
</body>
</html>
