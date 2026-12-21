<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración | DescubreTarija</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .admin-content {
            height: 100vh;
            min-height: 100vh;
            padding: 0 !important;
            margin-left: 260px !important;
            overflow: hidden;
        }

        #contenidoAdmin {
            display: block;
            width: 100%;
            height: 100vh;
            border: 0;
            background: #f3f5f8;
        }

        @media (max-width: 700px) {
            .admin-sidebar {
                width: 220px;
            }

            .admin-content {
                margin-left: 220px !important;
            }
        }
    </style>
</head>
<body>

<div class="admin-layout">

    <?php include("includes/sidebar.php"); ?>

    <main class="admin-content">
        <iframe
            id="contenidoAdmin"
            name="contenidoAdmin"
            src="inicio.php"
            title="Contenido administrativo">
        </iframe>
    </main>

</div>

<script>
const marco = document.getElementById("contenidoAdmin");

marco.addEventListener("load", function () {
    try {
        const documento = marco.contentDocument;

        if (!documento) return;

        let estilo = documento.getElementById("estiloMarcoAdmin");

        if (!estilo) {
            estilo = documento.createElement("style");
            estilo.id = "estiloMarcoAdmin";
            documento.head.appendChild(estilo);
        }

        estilo.textContent = `
            .admin-sidebar {
                display: none !important;
            }

            .admin-content {
                margin-left: 0 !important;
                width: 100% !important;
                max-width: none !important;
                padding: 30px !important;
                min-height: 100vh !important;
            }

            body {
                overflow-x: hidden !important;
            }
        `;
    } catch (error) {
        console.error("No se pudo adaptar el contenido:", error);
    }
});

document.querySelectorAll(".admin-menu a").forEach(function(enlace) {
    enlace.addEventListener("click", function() {
        document.querySelectorAll(".admin-menu a").forEach(function(item) {
            item.classList.remove("activo");
        });

        this.classList.add("activo");
    });
});
</script>

</body>
</html>
