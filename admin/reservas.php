<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$mensaje = "";

// Cambiar estado
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cambiar_estado"])) {
    $id = (int)$_POST["id"];
    $estado = $_POST["estado"];

    $estadosPermitidos = ["Pendiente", "Confirmada", "Cancelada"];

    if (in_array($estado, $estadosPermitidos, true)) {
        $stmt = mysqli_prepare($conexion, "UPDATE reservas SET estado = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $estado, $id);

        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Estado de la reserva actualizado correctamente.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Eliminar reserva
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $id = (int)$_POST["id"];

    $stmt = mysqli_prepare($conexion, "DELETE FROM reservas WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $mensaje = "Reserva eliminada correctamente.";
    }

    mysqli_stmt_close($stmt);
}

// Consultar reservas
$sql = "SELECT * FROM reservas ORDER BY fecha_reserva DESC";
$resultado = mysqli_query($conexion, $sql);

$totalReservas = mysqli_num_rows($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar reservas | DescubreTarija</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f4f5;
            color: #263238;
        }

        header {
            background: #173b50;
            color: white;
            padding: 22px 30px;
        }

        header h1 {
            margin: 0;
            font-size: 25px;
        }

        header p {
            margin: 7px 0 0;
            color: #e5c98d;
        }

        .contenedor {
            max-width: 1250px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .superior {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .tarjeta {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
            margin-bottom: 22px;
        }

        .estadistica {
            font-size: 15px;
            color: #666;
        }

        .estadistica strong {
            display: block;
            font-size: 30px;
            color: #173b50;
            margin-top: 8px;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th {
            background: #173b50;
            color: white;
            text-align: left;
            padding: 13px;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 13px;
        }

        tr:hover {
            background: #f8fafb;
        }

        select, button {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            cursor: pointer;
            border: none;
            background: #173b50;
            color: white;
        }

        button:hover {
            opacity: .85;
        }

        .eliminar {
            background: #b83232;
        }

        .mensaje {
            background: #d9f2df;
            color: #216b35;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .volver {
            display: inline-block;
            background: #d9a441;
            color: #173b50;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 6px;
            font-weight: bold;
        }

        .vacio {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        @media(max-width:600px) {
            header {
                padding: 20px;
            }

            .contenedor {
                padding: 0 12px;
            }
        }
    </style>
    <link rel="stylesheet" href="admin.css">
</head>

<body>
<div class="admin-layout">
<?php include("includes/sidebar.php"); ?>
<div class="admin-content">

<header>
    <h1>DescubreTarija</h1>
    <p>Administración de reservas de visitantes</p>
</header>

<main class="contenedor">

    <div class="superior">
        <div>
            <h2>Reservas registradas</h2>
            <p>Consulta y administra las solicitudes de los visitantes.</p>
        </div>

        <a href="panel.php" class="volver">Volver al panel</a>
    </div>

    <?php if ($mensaje != ""): ?>
        <div class="mensaje">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <div class="tarjeta">
        <div class="estadistica">
            Total de reservas registradas
            <strong><?php echo $totalReservas; ?></strong>
        </div>
    </div>

    <div class="tarjeta">

        <?php if ($totalReservas > 0): ?>

        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Visitante</th>
                        <th>Contacto</th>
                        <th>Experiencia</th>
                        <th>Fecha</th>
                        <th>Pasajeros</th>
                        <th>Precio unitario</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($reserva = mysqli_fetch_assoc($resultado)): ?>

                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($reserva["codigo"]); ?></strong>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($reserva["nombre"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($reserva["telefono"]); ?><br>
                            <?php echo htmlspecialchars($reserva["correo"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($reserva["experiencia"]); ?>
                        </td>

                        <td>
                            <?php echo date("d/m/Y", strtotime($reserva["fecha"])); ?>
                        </td>

                        <td>
                            <?php echo (int)$reserva["pasajeros"]; ?>
                        </td>

                        <td>
                            Bs. <?php echo number_format((float)$reserva["precio_unitario"], 2); ?>
                        </td>

                        <td>
                            <strong>
                                Bs. <?php echo number_format((float)$reserva["total"], 2); ?>
                            </strong>
                        </td>

                        <td>
                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo (int)$reserva["id"]; ?>">

                                <select name="estado">
                                    <option value="Pendiente" <?php echo $reserva["estado"] == "Pendiente" ? "selected" : ""; ?>>Pendiente</option>
                                    <option value="Confirmada" <?php echo $reserva["estado"] == "Confirmada" ? "selected" : ""; ?>>Confirmada</option>
                                    <option value="Cancelada" <?php echo $reserva["estado"] == "Cancelada" ? "selected" : ""; ?>>Cancelada</option>
                                </select>

                                <button type="submit" name="cambiar_estado">Guardar</button>
                            </form>
                        </td>

                        <td>
                            <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta reserva?');">
                                <input type="hidden" name="id" value="<?php echo (int)$reserva["id"]; ?>">
                                <button type="submit" name="eliminar" class="eliminar">Eliminar</button>
                            </form>
                        </td>
                    </tr>

                <?php endwhile; ?>

                </tbody>
            </table>
        </div>

        <?php else: ?>

            <div class="vacio">
                <h3>No hay reservas registradas</h3>
                <p>Cuando un visitante realice una reserva, aparecerá aquí.</p>
            </div>

        <?php endif; ?>

    </div>

</main>

</div>
</div>
</body>
</html>
