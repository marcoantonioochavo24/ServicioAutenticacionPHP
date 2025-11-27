<?php
session_start();

// Si ya hay sesión, no tiene sentido mostrar esta página
if (isset($_SESSION["usuario"])) {
    header("Location: bienvenida.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sin permisos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8d7da;
        }
        .box {
            max-width: 480px;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
<div class="card box shadow-sm">
    <div class="card-body">
        <h1 class="h4 mb-3 text-danger">No tienes permisos</h1>
        <p class="mb-3">
            Para acceder a la zona privada es necesario iniciar sesión primero.
        </p>
        <a href="index.php" class="btn btn-danger">
            Volver al login
        </a>
    </div>
</div>
</body>
</html>
