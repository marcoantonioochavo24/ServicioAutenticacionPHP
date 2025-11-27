<?php
session_start();

// Si no hay usuario en sesión, lo mando a la página de sin permisos
if (!isset($_SESSION["usuario"])) {
    header("Location: sin_permiso.php");
    exit;
}

$usuario = $_SESSION["usuario"];
$fecha   = date("d/m/Y");
$hora    = date("H:i");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Zona privada</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
        }
        .zona-wrapper {
            padding-top: 30px;
            padding-bottom: 40px;
        }
        .zona-header {
            padding: 10px 0;
            margin-bottom: 25px;
            border-bottom: 2px solid #198754;
        }
        .zona-card {
            max-width: 650px;
        }
    </style>
</head>
<body>
<div class="container zona-wrapper">
    <header class="zona-header text-center">
        <h1 class="h3 mb-0">Zona privada</h1>
        <small class="text-muted">Servicio de autenticación con sesiones en PHP</small>
    </header>

    <main class="d-flex justify-content-center">
        <div class="card shadow-sm zona-card">
            <div class="card-body">
                <h2 class="h4 mb-3">Bienvenido, <?php echo htmlspecialchars($usuario); ?></h2>

                <p class="mb-3">
                    Has iniciado sesión correctamente. Datos de esta sesión:
                </p>

                <ul class="list-group mb-3">
                    <li class="list-group-item">
                        <strong>Usuario:</strong> <?php echo htmlspecialchars($usuario); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Fecha:</strong> <?php echo $fecha; ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Hora:</strong> <?php echo $hora; ?>
                    </li>
                </ul>

                <p class="mb-4">
                    Aquí iría el contenido privado de la aplicación (panel, datos, etc.).
                    Para la práctica lo dejo solo con este resumen de sesión.
                </p>

                <form action="cerrar_sesion.php" method="post">
                    <button type="submit" class="btn btn-outline-danger">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>
