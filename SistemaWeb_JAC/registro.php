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
$exito = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $nombre = $_POST['nombre'] ?? '';
        $correo = $_POST['correo'] ?? '';
        $password_plano = $_POST['password'] ?? '';
        $password_hasheada = password_hash($password_plano, PASSWORD_DEFAULT);

        try {
            $query = "INSERT INTO usuarios (nombre, correo, contraseña, rol) VALUES (:nombre, :correo, :password, 'Admin')";
            $stmt = $conexion->prepare($query);
            $stmt->execute([
                'nombre' => $nombre,
                'correo' => $correo,
                'password' => $password_hasheada,
            ]);

            $exito = "¡Registro exitoso! Redirigiendo al login...";
            header("Refresh:3; url=index.php");

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = "El correo electrónico ya está registrado.";
            } else {
                $error = "Error en el registro. Inténtalo de nuevo.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registro - JACSPORT</title>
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

            <h2>Crear Cuenta</h2>

            <form method="POST" action="registro.php" autocomplete="off">
                <div class="auth-input-group">
                    <input type="text" name="nombre" placeholder="Nombre completo" required autocomplete="jacs-no-name" />
                </div>
                <div class="auth-input-group">
                    <input type="email" name="correo" placeholder="Correo electrónico" required autocomplete="jacs-no-email" />
                </div>
                <div class="auth-input-group">
                    <input type="password" name="password" placeholder="Contraseña" required autocomplete="jacs-new-pass-1" />
                </div>
                <div class="auth-input-group">
                    <input type="password" name="confirm_password" placeholder="Confirmar contraseña" required autocomplete="jacs-new-pass-2" />
                </div>

                <?php if ($error): ?>
                    <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($exito): ?>
                    <div class="auth-exito"><?php echo htmlspecialchars($exito); ?></div>
                <?php endif; ?>

                <button type="submit" <?php if ($exito) echo 'disabled'; ?>>Registrar</button>
            </form>

            <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión aquí</a></p>
        </div>
    </div>
</body>
</html>