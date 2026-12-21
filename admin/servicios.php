<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$mensaje = "";
$editar = false;

$nombre = "";
$categoria = "";
$descripcion = "";
$direccion = "";
$telefono = "";

// REGISTRAR SERVICIO
if (isset($_POST["registrar"])) {

    $nombre = trim($_POST["nombre"]);
    $categoria = trim($_POST["categoria"]);
    $descripcion = trim($_POST["descripcion"]);
    $direccion = trim($_POST["direccion"]);
    $telefono = trim($_POST["telefono"]);

    if ($nombre != "" && $categoria != "") {

        $sql = "INSERT INTO servicios
                (nombre, categoria, descripcion, direccion, telefono)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $nombre,
            $categoria,
            $descripcion,
            $direccion,
            $telefono
        );

        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Servicio registrado correctamente.";
        } else {
            $mensaje = "Error al registrar el servicio.";
        }

        mysqli_stmt_close($stmt);

    } else {
        $mensaje = "Completa los campos obligatorios.";
    }
}

// ACTUALIZAR SERVICIO
if (isset($_POST["actualizar"])) {

    $id = $_POST["id"];
    $nombre = trim($_POST["nombre"]);
    $categoria = trim($_POST["categoria"]);
    $descripcion = trim($_POST["descripcion"]);
    $direccion = trim($_POST["direccion"]);
    $telefono = trim($_POST["telefono"]);

    $sql = "UPDATE servicios SET
            nombre = ?,
            categoria = ?,
            descripcion = ?,
            direccion = ?,
            telefono = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $nombre,
        $categoria,
        $descripcion,
        $direccion,
        $telefono,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        $mensaje = "Servicio actualizado correctamente.";
    } else {
        $mensaje = "Error al actualizar el servicio.";
    }

    mysqli_stmt_close($stmt);
}

// ELIMINAR SERVICIO
if (isset($_POST["eliminar"])) {

    $id = $_POST["id"];

    $sql = "DELETE FROM servicios WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $mensaje = "Servicio eliminado correctamente.";
    } else {
        $mensaje = "Error al eliminar el servicio.";
    }

    mysqli_stmt_close($stmt);
}

// CARGAR DATOS PARA EDITAR
if (isset($_GET["editar"])) {

    $id = $_GET["editar"];

    $sql = "SELECT * FROM servicios WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $resultado_editar = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado_editar) == 1) {

        $fila = mysqli_fetch_assoc($resultado_editar);

        $nombre = $fila["nombre"];
        $categoria = $fila["categoria"];
        $descripcion = $fila["descripcion"];
        $direccion = $fila["direccion"];
        $telefono = $fila["telefono"];

        $id_editar = $fila["id"];
        $editar = true;
    }

    mysqli_stmt_close($stmt);
}

// CONSULTAR SERVICIOS
$sql = "SELECT * FROM servicios ORDER BY id DESC";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrar servicios | Turismo Tarija</title>

    <link rel="stylesheet" href="../css/styles.css>

<style>
.admin-contenedor {
    max-width: 1100px;
    margin: 35px auto;
    padding: 25px;
}

.admin-panel {
    width: 100%;
}

.admin-panel h1 {
    color: #123448;
    margin-bottom: 12px;
}

.admin-panel form:first-of-type {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin: 25px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,.08);
}

.admin-panel label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

.admin-panel input:not([type=hidden]),
.admin-panel textarea {
    width: 100%;
    padding: 11px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

.admin-panel article {
    background: white;
    padding: 22px;
    margin: 18px 0;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,.08);
}

.admin-panel article img {
    max-width: 200px;
    height: auto;
    border-radius: 8px;
    display: block;
    margin: 12px 0;
}

.admin-panel button {
    padding: 10px 16px;
    border: 0;
    border-radius: 5px;
    background: #315d48;
    color: white;
    cursor: pointer;
}

.admin-panel a {
    color: #315d48;
}

@media(max-width:700px) {
    .admin-contenedor {
        padding: 12px;
    }
}
</style>

</head>

<body>

<main class="admin-contenedor">

<section class="admin-panel">

    <h1>Administrar servicios turísticos</h1>

    <p>
        Bienvenido,
        <?php echo htmlspecialchars($_SESSION["nombre"]); ?>
    </p>

    <?php if ($mensaje != "") { ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php } ?>

    <hr>

    <h2>
        <?php
        if ($editar) {
            echo "Editar servicio";
        } else {
            echo "Registrar nuevo servicio";
        }
        ?>
    </h2>

    <form action="servicios.php" method="POST">

        <?php if ($editar) { ?>
            <input type="hidden" name="id"
                   value="<?php echo $id_editar; ?>">
        <?php } ?>

        <label for="nombre">Nombre del establecimiento:</label>

        <input type="text" id="nombre" name="nombre"
               value="<?php echo htmlspecialchars($nombre); ?>"
               required>

        <label for="categoria">Categoría:</label>

        <input type="text" id="categoria" name="categoria"
               value="<?php echo htmlspecialchars($categoria); ?>"
               placeholder="Restaurante, hotel, alojamiento..."
               required>

        <label for="descripcion">Descripción:</label>

        <textarea id="descripcion" name="descripcion"
                  rows="4"><?php echo htmlspecialchars($descripcion); ?></textarea>

        <label for="direccion">Dirección:</label>

        <input type="text" id="direccion" name="direccion"
               value="<?php echo htmlspecialchars($direccion); ?>">

        <label for="telefono">Teléfono:</label>

        <input type="text" id="telefono" name="telefono"
               value="<?php echo htmlspecialchars($telefono); ?>">

        <?php if ($editar) { ?>

            <button type="submit" name="actualizar">
                Guardar cambios
            </button>

            <a href="servicios.php">Cancelar edición</a>

        <?php } else { ?>

            <button type="submit" name="registrar">
                Registrar servicio
            </button>

        <?php } ?>

    </form>

    <hr>

    <h2>Servicios registrados</h2>

    <?php if (mysqli_num_rows($resultado) > 0) { ?>

        <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>

            <article>

                <h3>
                    <?php echo htmlspecialchars($fila["nombre"]); ?>
                </h3>

                <p>
                    <strong>Categoría:</strong>
                    <?php echo htmlspecialchars($fila["categoria"]); ?>
                </p>

                <p>
                    <?php echo htmlspecialchars($fila["descripcion"]); ?>
                </p>

                <p>
                    <strong>Dirección:</strong>
                    <?php echo htmlspecialchars($fila["direccion"]); ?>
                </p>

                <p>
                    <strong>Teléfono:</strong>
                    <?php echo htmlspecialchars($fila["telefono"]); ?>
                </p>

                <p>
                    <a href="servicios.php?editar=<?php echo $fila["id"]; ?>">
                        Editar
                    </a>
                </p>

                <form action="servicios.php" method="POST"
                      onsubmit="return confirm('¿Deseas eliminar este servicio?');">

                    <input type="hidden" name="id"
                           value="<?php echo $fila["id"]; ?>">

                    <button type="submit" name="eliminar">
                        Eliminar
                    </button>

                </form>

                <hr>

            </article>

        <?php } ?>

    <?php } else { ?>

        <p>No hay servicios registrados.</p>

    <?php } ?>

    <p>
        <a href="panel.php">Volver al panel administrativo</a>
    </p>

</section>

</main>

</body>
</html>

<?php
mysqli_close($conexion);
?>