<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$resultado = mysqli_query($conexion, "SELECT * FROM reservas ORDER BY fecha_reserva DESC");

if (!$resultado) {
    die("Error al consultar reservas.");
}

$total = mysqli_num_rows($resultado);

function datoReserva($valor) {
    return htmlspecialchars((string)($valor ?? "-"), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reservas | DescubreTarija</title>
<link rel="stylesheet" href="admin.css">
<style>
.resumen-registro{background:white;padding:20px;border-radius:12px;margin:20px 0}
.resumen-registro strong{font-size:28px;color:#123448}
.contenedor-tabla{background:white;border-radius:12px;overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:13px}
th,td{padding:13px;text-align:left;border-bottom:1px solid #e5e9ed;white-space:nowrap}
th{background:#123448;color:white}
</style>
</head>
<body>
<div class="admin-layout">
<?php include("includes/sidebar.php"); ?>
<main class="admin-content">
<h1>Reservas</h1>
<p>Consulta de reservas realizadas por los visitantes del sitio web.</p>

<div class="resumen-registro">
Total de reservas registradas<br>
<strong><?php echo $total; ?></strong>
</div>

<div class="contenedor-tabla">
<table>
<thead>
<tr>
<th>ID</th><th>Código</th><th>Cliente</th><th>Teléfono</th>
<th>Correo</th><th>Experiencia</th><th>Fecha</th>
<th>Pasajeros</th><th>Precio unitario</th><th>Total</th>
<th>Estado</th><th>Fecha de reserva</th>
</tr>
</thead>
<tbody>
<?php if ($total > 0) { ?>
<?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
<tr>
<td><?php echo datoReserva($fila["id"]); ?></td>
<td><?php echo datoReserva($fila["codigo"]); ?></td>
<td><?php echo datoReserva($fila["nombre"]); ?></td>
<td><?php echo datoReserva($fila["telefono"]); ?></td>
<td><?php echo datoReserva($fila["correo"]); ?></td>
<td><?php echo datoReserva($fila["experiencia"]); ?></td>
<td><?php echo datoReserva($fila["fecha"]); ?></td>
<td><?php echo datoReserva($fila["pasajeros"]); ?></td>
<td>Bs. <?php echo number_format((float)$fila["precio_unitario"],2); ?></td>
<td>Bs. <?php echo number_format((float)$fila["total"],2); ?></td>
<td><?php echo datoReserva($fila["estado"]); ?></td>
<td><?php echo datoReserva($fila["fecha_reserva"]); ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr><td colspan="12">Todavía no hay reservas registradas.</td></tr>
<?php } ?>
</tbody>
</table>
</div>
</main>
</div>
</body>
</html>
