<?php
session_start();

// Si ya hay sesión, mando directo a la zona privada
if (isset($_SESSION["usuario"])) {
    header("Location: bienvenida.php");
    exit;
}

// Usuarios de ejemplo (nombre => contraseña)
$usuarios = [
    "admin"   => "1234",
    "usuario" => "abcd"
];

$mensajeError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["usuario"] ?? "");
    $clave  = trim($_POST["password"] ?? "");

    if (isset($usuarios[$nombre]) && $usuarios[$nombre] === $clave) {
        $_SESSION["usuario"] = $nombre;
        header("Location: bienvenida.php");
        exit;
    } else {
        $mensajeError = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
        }
        .login-wrapper {
            min-height: 100vh;
        }
        .login-card {
            max-width: 430px;
            width: 100%;
        }
        .login-header {
            border-bottom: 3px solid #198754;
        }
        .btn-login {
            background-color: #198754;
            border-color: #198754;
        }
        .btn-login:hover {
            background-color: #146c43;
            border-color: #146c43;
        }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center login-wrapper">
    <div class="card shadow-sm login-card">
        <div class="card-body">
            <div class="login-header pb-2 mb-3">
                <h1 class="h4 mb-0 text-center">Login</h1>
            </div>

            <p class="text-muted text-center mb-4">
                Mini servicio de autenticación con sesiones en PHP.
            </p>

            <?php if ($mensajeError): ?>
                <div class="alert alert-danger py-2">
                    <?php echo htmlspecialchars($mensajeError); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="index.php" novalidate>
                <div class="mb-3">
                    <label for="usuario" class="form-label">Nombre de usuario</label>
                    <input
                        type="text"
                        class="form-control"
                        id="usuario"
                        name="usuario"
                        required
                        autocomplete="off"
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        required
                    >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-login">
                        Iniciar sesión
                    </button>
                </div>
            </form>
        </div>

        <div class="card-footer text-center small text-muted">
            ServicioAutenticacionPHP · Marco Antonio Ochavo Fernández
        </div>
    </div>
</div>
</body>
</html>
