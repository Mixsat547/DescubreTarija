<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$resultado = mysqli_query($conexion, "SELECT * FROM consultas ORDER BY fecha DESC");

if (!$resultado) {
    die("Error al consultar mensajes.");
}

$total = mysqli_num_rows($resultado);

function datoConsulta($valor) {
    return htmlspecialchars((string)($valor ?? "-"), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Consultas | DescubreTarija</title>
<link rel="stylesheet" href="admin.css">
<style>
.resumen-registro{background:white;padding:20px;border-radius:12px;margin:20px 0}
.resumen-registro strong{font-size:28px;color:#123448}
.tarjeta-consulta{background:white;padding:22px;border-radius:12px;margin-bottom:18px;box-shadow:0 4px 15px rgba(0,0,0,.05)}
.tarjeta-consulta h2{color:#123448;margin-top:0}
.tarjeta-consulta p{line-height:1.6}
</style>
</head>
<body>
<div class="admin-layout">
<?php include("includes/sidebar.php"); ?>
<main class="admin-content">
<h1>Consultas de visitantes</h1>
<p>Mensajes recibidos mediante el formulario de contacto del sitio web.</p>

<div class="resumen-registro">
Total de consultas recibidas<br>
<strong><?php echo $total; ?></strong>
</div>

<?php if ($total > 0) { ?>
<?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
<article class="tarjeta-consulta">
<h2>Consulta N.º <?php echo datoConsulta($fila["id"]); ?></h2>
<p><strong>Nombre:</strong> <?php echo datoConsulta($fila["nombres"]." ".$fila["apellido_paterno"]." ".$fila["apellido_materno"]); ?></p>
<p><strong>Correo:</strong> <?php echo datoConsulta($fila["correo"]); ?></p>
<p><strong>Teléfono:</strong> <?php echo datoConsulta($fila["telefono"]); ?></p>
<p><strong>Motivo:</strong> <?php echo datoConsulta($fila["motivo"]); ?></p>
<p><strong>Medio preferido:</strong> <?php echo datoConsulta($fila["medio"]); ?></p>
<p><strong>Fecha:</strong> <?php echo datoConsulta($fila["fecha"]); ?></p>
<p><strong>Mensaje:</strong><br><?php echo nl2br(datoConsulta($fila["mensaje"])); ?></p>
<p><strong>Aceptó condiciones:</strong> <?php echo $fila["acepto"] ? "Sí" : "No"; ?></p>
</article>
<?php } ?>
<?php } else { ?>
<p>Todavía no hay consultas registradas.</p>
<?php } ?>
</main>
</div>
</body>
</html>
