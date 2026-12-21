<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$mensaje = "";
$experienciaEditar = null;

if (isset($_GET["editar"])) {
    $id = intval($_GET["editar"]);

    $stmt = mysqli_prepare($conexion, "SELECT * FROM experiencias WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $resultadoEditar = mysqli_stmt_get_result($stmt);
    $experienciaEditar = mysqli_fetch_assoc($resultadoEditar);

    mysqli_stmt_close($stmt);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $accion = $_POST["accion"] ?? "";

    if ($accion === "guardar") {

        $id = intval($_POST["id"] ?? 0);
        $nombre = trim($_POST["nombre"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");
        $duracion = trim($_POST["duracion"] ?? "");
        $precio = floatval($_POST["precio"] ?? 0);
        $imagen = trim($_POST["imagen"] ?? "");

        if ($nombre === "" || $descripcion === "" || $duracion === "" || $imagen === "" || $precio < 0) {
            $mensaje = "Completa todos los campos correctamente.";
        } else {

            if ($id > 0) {
                $sql = "UPDATE experiencias
                        SET nombre=?, descripcion=?, duracion=?, precio=?, imagen=?
                        WHERE id=?";

                $stmt = mysqli_prepare($conexion, $sql);
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssdsi",
                    $nombre,
                    $descripcion,
                    $duracion,
                    $precio,
                    $imagen,
                    $id
                );
            } else {
                $sql = "INSERT INTO experiencias
                        (nombre, descripcion, duracion, precio, imagen)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conexion, $sql);
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssds",
                    $nombre,
                    $descripcion,
                    $duracion,
                    $precio,
                    $imagen
                );
            }

            if (mysqli_stmt_execute($stmt)) {
                header("Location: experiencias.php?guardado=1");
                exit();
            } else {
                $mensaje = "No se pudo guardar la experiencia.";
            }

            mysqli_stmt_close($stmt);
        }
    }

    if ($accion === "eliminar") {
        $id = intval($_POST["id"]);

        $stmt = mysqli_prepare($conexion, "DELETE FROM experiencias WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: experiencias.php?eliminado=1");
            exit();
        }

        mysqli_stmt_close($stmt);
    }

    if ($accion === "estado") {
        $id = intval($_POST["id"]);

        $stmt = mysqli_prepare(
            $conexion,
            "UPDATE experiencias SET estado = IF(estado = 1, 0, 1) WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: experiencias.php");
        exit();
    }
}

if (isset($_GET["guardado"])) {
    $mensaje = "La experiencia se guardó correctamente.";
}

if (isset($_GET["eliminado"])) {
    $mensaje = "La experiencia fue eliminada.";
}

$resultado = mysqli_query($conexion, "SELECT * FROM experiencias ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Administrar experiencias | DescubreTarija</title>
<link rel="stylesheet" href="../css/styles.css">

<style>
.admin-contenedor {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

.admin-formulario {
    background: #f5f1e9;
    padding: 25px;
    border-radius: 12px;
    margin: 25px 0;
}

.admin-formulario label {
    display: block;
    font-weight: bold;
    margin: 12px 0 6px;
}

.admin-formulario input,
.admin-formulario textarea {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-family: inherit;
}

.admin-formulario textarea {
    min-height: 100px;
}

.admin-tabla {
    width: 100%;
    border-collapse: collapse;
    background: white;
    margin-top: 20px;
}

.admin-tabla th,
.admin-tabla td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

.admin-tabla th {
    background: #173b50;
    color: white;
}

.admin-tabla img {
    width: 100px;
    height: 65px;
    object-fit: cover;
}

.admin-acciones {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.admin-acciones form {
    display: inline;
}

.admin-boton {
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    background: #173b50;
    color: white;
    font-size: 13px;
}

.admin-mensaje {
    padding: 12px;
    background: #e4f5e8;
    border-radius: 6px;
    margin: 15px 0;
}

@media(max-width:700px) {
    .admin-tabla {
        font-size: 12px;
    }

    .admin-tabla th,
    .admin-tabla td {
        padding: 6px;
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

    <h1>Administrar experiencias</h1>

    <p>
        Desde aquí puedes gestionar los recorridos turísticos
        disponibles en DescubreTarija.
    </p>

    <p>
        <a href="panel.php">Volver al panel administrativo</a> |
        <a href="../experiencias.php" target="_blank">Ver página pública</a>
    </p>

    <?php if ($mensaje !== ""): ?>
        <div class="admin-mensaje">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>

    <section class="admin-formulario">

        <h2>
            <?php echo $experienciaEditar ? "Editar experiencia" : "Registrar nueva experiencia"; ?>
        </h2>

        <form method="POST" action="experiencias.php">

            <input type="hidden" name="accion" value="guardar">

            <input type="hidden" name="id"
                   value="<?php echo $experienciaEditar ? intval($experienciaEditar["id"]) : 0; ?>">

            <label for="nombre">Nombre de la experiencia</label>
            <input type="text" id="nombre" name="nombre" maxlength="120"
                   value="<?php echo htmlspecialchars($experienciaEditar["nombre"] ?? ""); ?>"
                   required>

            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" required><?php
                echo htmlspecialchars($experienciaEditar["descripcion"] ?? "");
            ?></textarea>

            <label for="duracion">Duración</label>
            <input type="text" id="duracion" name="duracion"
                   value="<?php echo htmlspecialchars($experienciaEditar["duracion"] ?? ""); ?>"
                   required>

            <label for="precio">Precio por persona (Bs.)</label>
            <input type="number" id="precio" name="precio"
                   min="0" step="0.50"
                   value="<?php echo htmlspecialchars($experienciaEditar["precio"] ?? ""); ?>"
                   required>

            <label for="imagen">Ruta de la imagen</label>
            <input type="text" id="imagen" name="imagen"
                   placeholder="img/portada.jpg"
                   value="<?php echo htmlspecialchars($experienciaEditar["imagen"] ?? ""); ?>"
                   required>

            <p>Ejemplo: img/portada.jpg o img/catedral.jpg</p>

            <br>

            <button type="submit" class="admin-boton">
                <?php echo $experienciaEditar ? "Guardar cambios" : "Registrar experiencia"; ?>
            </button>

            <?php if ($experienciaEditar): ?>
                <a href="experiencias.php" class="admin-boton">Cancelar edición</a>
            <?php endif; ?>

        </form>

    </section>

    <h2>Experiencias registradas</h2>

    <table class="admin-tabla">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Experiencia</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

        <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>

            <tr>
                <td>
                    <img src="../<?php echo htmlspecialchars($fila["imagen"]); ?>"
                         alt="Imagen de experiencia">
                </td>

                <td>
                    <strong><?php echo htmlspecialchars($fila["nombre"]); ?></strong>
                    <br>
                    <?php echo htmlspecialchars($fila["duracion"]); ?>
                </td>

                <td>
                    Bs. <?php echo number_format($fila["precio"], 2); ?>
                </td>

                <td>
                    <?php echo $fila["estado"] ? "Disponible" : "No disponible"; ?>
                </td>

                <td>
                    <div class="admin-acciones">

                        <a class="admin-boton"
                           href="experiencias.php?editar=<?php echo $fila["id"]; ?>">
                            Editar
                        </a>

                        <form method="POST" onsubmit="return confirm('¿Cambiar el estado de esta experiencia?');">
                            <input type="hidden" name="accion" value="estado">
                            <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
                            <button class="admin-boton" type="submit">
                                Activar/desactivar
                            </button>
                        </form>

                        <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta experiencia?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
                            <button class="admin-boton" type="submit">
                                Eliminar
                            </button>
                        </form>

                    </div>
                </td>
            </tr>

        <?php endwhile; ?>

        </tbody>
    </table>

</main>

</div>
</div>
</body>
</html>
