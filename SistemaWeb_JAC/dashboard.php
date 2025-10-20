<?php
session_start();
include("bd/conexion.php");

// Evitar cacheo
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Si no está autenticado, redirige al login
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

$logueado = true;
$modulo = $_GET['mod'] ?? 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>JACSPORT</title>
    <link rel="icon" type="image/png" href="img/Logo_JAC.png" />
    <link rel="stylesheet" href="css/estilos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script>
        // Bloquear botón atrás y mostrar confirmación
        (function() {
            // Añadimos un estado extra para bloquear atrás
            history.pushState(null, null, location.href);
            window.addEventListener('popstate', function(event) {
                if (confirm("¿Seguro que quieres salir? Tendrás que iniciar sesión de nuevo.")) {
                    // Si confirma, redirige a logout para cerrar sesión
                    window.location.href = "bd/logoutp.php";
                } else {
                    // Si cancela, volvemos a poner el estado para bloquear atrás
                    history.pushState(null, null, location.href);
                }
            });
        })();
    </script>
    <script src="js/user-panel.js" defer></script>
</head>
<body>
    <div class="sidebar">
        <div class="logo-sidebar">
            <img src="img/Logo_JAC.png" alt="Logo JAC" />
        </div>
        <ul>
            <li><a href="dashboard.php?mod=inicio" class="<?php echo $modulo == 'inicio' ? 'active' : ''; ?>"><i class="fas fa-home"></i> <span>Inicio</span></a></li>
            <li><a href="dashboard.php?mod=marketing" class="<?php echo $modulo == 'marketing' ? 'active' : ''; ?>"><i class="fas fa-bullhorn"></i> <span>Marketing</span></a></li>
            <li><a href="dashboard.php?mod=contenidos" class="<?php echo $modulo == 'contenidos' ? 'active' : ''; ?>"><i class="fas fa-file-alt"></i> <span>Contenidos</span></a></li>
            <li><a href="dashboard.php?mod=ventas" class="<?php echo $modulo == 'ventas' ? 'active' : ''; ?>"><i class="fas fa-shopping-cart"></i> <span>Ventas</span></a></li>
            <li><a href="dashboard.php?mod=comercio" class="<?php echo $modulo == 'comercio' ? 'active' : ''; ?>"><i class="fas fa-store"></i> <span>Comercio</span></a></li>
            <li><a href="dashboard.php?mod=servicio" class="<?php echo $modulo == 'servicio' ? 'active' : ''; ?>"><i class="fas fa-headset"></i> <span>Servicio</span></a></li>
            <li><a href="dashboard.php?mod=datos" class="<?php echo $modulo == 'datos' ? 'active' : ''; ?>"><i class="fas fa-database"></i> <span>Datos</span></a></li>
            <li><a href="dashboard.php?mod=automatizacion" class="<?php echo $modulo == 'automatizacion' ? 'active' : ''; ?>"><i class="fas fa-robot"></i> <span>Automatización</span></a></li>
            <li><a href="dashboard.php?mod=informes" class="<?php echo $modulo == 'informes' ? 'active' : ''; ?>"><i class="fas fa-chart-bar"></i> <span>Informes</span></a></li>
        </ul>
    </div>

    <div class="main-container">
        <header class="main-header">
            <div class="header-logo"></div>
            <div class="header-user-area">
                <?php if (!$logueado): ?>
                    <a href="index.php" class="login-btn">Iniciar Sesión</a>
                <?php else: ?>
                    <div class="usuario" id="user-toggle">
                        Hola, <?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Usuario'); ?> <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="user-panel" id="user-panel">
                        <div class="user-panel-header">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Usuario'); ?></span>
                        </div>
                        <div class="user-panel-body">
                            <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($_SESSION['correo'] ?? 'correo@ejemplo.com'); ?></p>
                        </div>
                        <div class="user-panel-footer">
                            <a href="bd/logoutp.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </header>

        <main class="content">
            <?php if ($modulo == 'inicio'): ?>
                <div class="home-section">
                    <img src="img/14.jpg" alt="Tenis deportivos" class="hero-graphic graphic-1" />
                    <img src="img/7.jpg" alt="Tenis para running" class="hero-graphic graphic-2" />
                    <img src="img/9.jpg" alt="Atleta corriendo" class="hero-graphic graphic-3" />

                    <div class="vertical-dots">
                        <span></span><span></span><span></span><span></span><span></span><span></span>
                    </div>

                    <div class="hero-text">
                        <h2>Bienvenido a <span class="highlight">JACSPORT</span></h2>
                        <p class="subtitle">Impulsamos tu rendimiento con tecnología y estilo en cada pisada.</p>
                        <a href="dashboard.php?mod=ventas" class="explore-btn">Explorar Productos</a>
                    </div>
                </div>
            <?php else: ?>
                <?php
                if (!$logueado) {
                    header("Location: index.php");
                    exit;
                }
                echo "<div class='module-placeholder'>";
                include("modulos/{$modulo}.php");
                echo "</div>";
                ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>