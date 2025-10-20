<?php
session_start();
include("bd/conexion.php");

// Evitar cacheo
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Si ya está autenticado, redirige al dashboard
if (isset($_SESSION['usuario'])) {
    header('Location: dashboard.php');
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = "SELECT * FROM usuarios WHERE correo = :usuario LIMIT 1";
    $stmt = $conexion->prepare($query);
    $stmt->execute(['usuario' => $usuario]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($password, $row['contraseña'])) {
        $_SESSION['usuario'] = $row['correo'];
        $_SESSION['nombre'] = !empty($row['nombre']) ? trim($row['nombre']) : $row['correo'];
        $_SESSION['correo'] = $row['correo'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - JACSPORT</title>
    <link rel="icon" type="image/png" href="img/Logo_JAC.png" />
    <link rel="stylesheet" href="css/auth-styles.css" />  <!-- Actualizado para el nuevo CSS -->
</head>
<body>
    <div class="auth-form-container">
        <div class="auth-vertical-dots">
            <span></span><span></span><span></span><span></span>
        </div>

        <div class="auth-form-box">
            <div class="auth-form-logo">
                <img src="img/JAC.png" alt="Logo JACSPORT" />
            </div>

            <h2>Iniciar Sesión</h2>

            <form method="POST" action="index.php" autocomplete="off">
                <div class="auth-input-group">
                    <input type="email" name="usuario" placeholder="Correo electrónico" required autocomplete="jacs-no-user" />
                </div>
                <div class="auth-input-group">
                    <input type="password" name="password" placeholder="Contraseña" required autocomplete="jacs-no-pass" />
                </div>

                <?php if ($error): ?>
                    <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <button type="submit">Entrar</button>
            </form>

            <p>¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
        </div>
    </div>
</body>
</html>