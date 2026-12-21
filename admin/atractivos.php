<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

function limpiar($valor) {
    return htmlspecialchars($valor ?? "", ENT_QUOTES, "UTF-8");
}

$mensaje = "";
$error = "";

/* ELIMINAR ATRACTIVO */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $id = (int)$_POST["id"];

    $stmt = mysqli_prepare($conexion, "DELETE FROM atractivos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: atractivos.php?mensaje=eliminado");
        exit();
    } else {
        $error = "No se pudo eliminar el atractivo.";
    }
}

/* REGISTRAR O ACTUALIZAR */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guardar"])) {
    $id = (int)($_POST["id"] ?? 0);
    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $imagen = trim($_POST["imagen"] ?? "");
    $ubicacion = trim($_POST["ubicacion"] ?? "");
    $latitud = trim($_POST["latitud"] ?? "");
    $longitud = trim($_POST["longitud"] ?? "");

    if ($nombre == "" || $descripcion == "") {
        $error = "El nombre y la descripción son obligatorios.";
    } elseif (
        ($latitud != "" && !is_numeric($latitud)) ||
        ($longitud != "" && !is_numeric($longitud))
    ) {
        $error = "Las coordenadas deben ser valores numéricos.";
    } elseif (($latitud == "") != ($longitud == "")) {
        $error = "Debes seleccionar ambas coordenadas en el mapa.";
    } else {
        if ($id > 0) {
            $sql = "UPDATE atractivos
                    SET nombre = ?, descripcion = ?, imagen = ?, ubicacion = ?,
                        latitud = NULLIF(?, ''),
                        longitud = NULLIF(?, '')
                    WHERE id = ?";

            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $nombre,
                $descripcion,
                $imagen,
                $ubicacion,
                $latitud,
                $longitud,
                $id
            );
        } else {
            $sql = "INSERT INTO atractivos
                    (nombre, descripcion, imagen, ubicacion, latitud, longitud)
                    VALUES (?, ?, ?, ?, NULLIF(?, ''), NULLIF(?, ''))";

            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $nombre,
                $descripcion,
                $imagen,
                $ubicacion,
                $latitud,
                $longitud
            );
        }

        if (mysqli_stmt_execute($stmt)) {
            header("Location: atractivos.php?mensaje=guardado");
            exit();
        } else {
            $error = "Error al guardar: " . mysqli_stmt_error($stmt);
        }
    }
}

/* MENSAJES */
if (isset($_GET["mensaje"])) {
    if ($_GET["mensaje"] == "guardado") {
        $mensaje = "El atractivo se guardó correctamente.";
    } elseif ($_GET["mensaje"] == "eliminado") {
        $mensaje = "El atractivo se eliminó correctamente.";
    }
}

/* CARGAR ATRACTIVO PARA EDITAR */
$editar = null;

if (isset($_GET["editar"])) {
    $idEditar = (int)$_GET["editar"];

    $stmt = mysqli_prepare($conexion, "SELECT * FROM atractivos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $idEditar);
    mysqli_stmt_execute($stmt);

    $resultadoEditar = mysqli_stmt_get_result($stmt);
    $editar = mysqli_fetch_assoc($resultadoEditar);

    if (!$editar) {
        $error = "No se encontró el atractivo solicitado.";
    }
}

/* LISTAR ATRACTIVOS */
$resultado = mysqli_query(
    $conexion,
    "SELECT * FROM atractivos ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar atractivos | Turismo Tarija</title>

    <link rel="stylesheet" href="../css/styles.css">

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        .admin-contenedor {
            max-width: 1100px;
            margin: 35px auto;
            padding: 25px;
        }

        .admin-formulario {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin: 25px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }

        .admin-formulario label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .admin-formulario input,
        .admin-formulario textarea {
            width: 100%;
            padding: 11px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .admin-formulario textarea {
            min-height: 100px;
            resize: vertical;
        }

        #mapa-admin {
            width: 100%;
            height: 350px;
            margin-top: 12px;
            border-radius: 8px;
            z-index: 1;
        }

        .tabla-admin {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        .tabla-admin th,
        .tabla-admin td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .tabla-admin th {
            background: #eee;
        }

        .tabla-admin img {
            width: 75px;
            height: 55px;
            object-fit: cover;
        }

        .mensaje-admin {
            padding: 12px;
            margin: 15px 0;
            background: #e4f5e8;
            border-radius: 5px;
        }

        .error-admin {
            padding: 12px;
            margin: 15px 0;
            background: #ffe5e5;
            border-radius: 5px;
        }

        .acciones-admin {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .boton-admin {
            display: inline-block;
            padding: 9px 14px;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            background: #315d48;
            color: white;
        }

        .boton-eliminar {
            background: #a83232;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        @media (max-width: 600px) {
            .admin-contenedor {
                padding: 12px;
            }
        }
    </style>
    <link rel="stylesheet" href="admin.css">
</head>

<body>
<div class="admin-layout">
<?php include("includes/sidebar.php"); ?>
<div class="admin-content">

<main class="admin-contenedor">

    <h1>Administrar atractivos turísticos</h1>

    <p>
        Bienvenido, <?php echo limpiar($_SESSION["nombre"]); ?>.
        Desde aquí puedes registrar, modificar y eliminar los atractivos
        turísticos de la plaza.
    </p>

    <p>
        <a href="panel.php">Volver al panel administrativo</a> |
        <a href="../como-llegar.php" target="_blank">Ver mapa público</a> |
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </p>

    <?php if ($mensaje != ""): ?>
        <div class="mensaje-admin"><?php echo limpiar($mensaje); ?></div>
    <?php endif; ?>

    <?php if ($error != ""): ?>
        <div class="error-admin"><?php echo limpiar($error); ?></div>
    <?php endif; ?>

    <section class="admin-formulario">

        <h2>
            <?php echo $editar ? "Editar atractivo" : "Registrar nuevo atractivo"; ?>
        </h2>

        <form method="POST" action="atractivos.php">

            <input type="hidden" name="id"
                   value="<?php echo limpiar($editar["id"] ?? ""); ?>">

            <label>Nombre del atractivo:</label>
            <input type="text" name="nombre" required maxlength="150"
                   value="<?php echo limpiar($editar["nombre"] ?? ""); ?>">

            <label>Descripción:</label>
            <textarea name="descripcion" required><?php
                echo limpiar($editar["descripcion"] ?? "");
            ?></textarea>

            <label>Ruta o nombre de la imagen:</label>
            <input type="text" name="imagen"
                   placeholder="img/monumento.jpg"
                   value="<?php echo limpiar($editar["imagen"] ?? ""); ?>">

            <label>Ubicación o dirección:</label>
            <input type="text" name="ubicacion"
                   placeholder="Calle, avenida o referencia"
                   value="<?php echo limpiar($editar["ubicacion"] ?? ""); ?>">

            <h3>Seleccionar ubicación en el mapa</h3>
            <p>Haz clic sobre el mapa para colocar el marcador del atractivo.</p>

            <div id="mapa-admin"></div>

            <label>Latitud:</label>
            <input type="text" id="latitud" name="latitud"
                   value="<?php echo limpiar($editar["latitud"] ?? ""); ?>"
                   placeholder="-21.5339000">

            <label>Longitud:</label>
            <input type="text" id="longitud" name="longitud"
                   value="<?php echo limpiar($editar["longitud"] ?? ""); ?>"
                   placeholder="-64.7342500">

            <br><br>

            <button type="submit" name="guardar" class="boton-admin">
                <?php echo $editar ? "Actualizar atractivo" : "Guardar atractivo"; ?>
            </button>

            <?php if ($editar): ?>
                <a href="atractivos.php" class="boton-admin">Cancelar edición</a>
            <?php endif; ?>

        </form>

    </section>

    <section>
        <h2>Atractivos registrados</h2>

        <div class="tabla-contenedor">
            <table class="tabla-admin">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Ubicación</th>
                        <th>Coordenadas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?php echo (int)$fila["id"]; ?></td>

                        <td>
                            <?php if (!empty($fila["imagen"])): ?>
                                <img src="../<?php echo limpiar($fila["imagen"]); ?>"
                                     alt="Imagen del atractivo">
                            <?php else: ?>
                                Sin imagen
                            <?php endif; ?>
                        </td>

                        <td><?php echo limpiar($fila["nombre"]); ?></td>

                        <td><?php echo limpiar($fila["ubicacion"]); ?></td>

                        <td>
                            <?php
                            echo limpiar($fila["latitud"]);
                            echo ", ";
                            echo limpiar($fila["longitud"]);
                            ?>
                        </td>

                        <td>
                            <div class="acciones-admin">

                                <a class="boton-admin"
                                   href="atractivos.php?editar=<?php echo (int)$fila["id"]; ?>">
                                    Editar
                                </a>

                                <form method="POST"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este atractivo?');">

                                    <input type="hidden" name="id"
                                           value="<?php echo (int)$fila["id"]; ?>">

                                    <button type="submit" name="eliminar"
                                            class="boton-admin boton-eliminar">
                                        Eliminar
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const mapa = L.map("mapa-admin").setView(
        [-21.5339, -64.73425], 17
    );

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: '&copy; OpenStreetMap'
    }).addTo(mapa);

    const campoLatitud = document.getElementById("latitud");
    const campoLongitud = document.getElementById("longitud");

    let marcador = null;

    function colocarMarcador(lat, lng) {
        if (marcador) {
            mapa.removeLayer(marcador);
        }

        marcador = L.marker([lat, lng], {
            draggable: true
        }).addTo(mapa);

        marcador.bindPopup("Ubicación del atractivo").openPopup();

        campoLatitud.value = Number(lat).toFixed(7);
        campoLongitud.value = Number(lng).toFixed(7);

        marcador.on("dragend", function(evento) {
            const posicion = evento.target.getLatLng();

            campoLatitud.value = posicion.lat.toFixed(7);
            campoLongitud.value = posicion.lng.toFixed(7);
        });
    }

    mapa.on("click", function(evento) {
        colocarMarcador(
            evento.latlng.lat,
            evento.latlng.lng
        );
    });

    <?php if ($editar && $editar["latitud"] !== null && $editar["longitud"] !== null): ?>
        colocarMarcador(
            <?php echo (float)$editar["latitud"]; ?>,
            <?php echo (float)$editar["longitud"]; ?>
        );

        mapa.setView([
            <?php echo (float)$editar["latitud"]; ?>,
            <?php echo (float)$editar["longitud"]; ?>
        ], 18);
    <?php endif; ?>
</script>

</div>
</div>
</body>
</html>
