<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos - CRM Tenis Deportivos</title>
    <link rel="stylesheet" href="css/auth-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php
$host = 'localhost';
$port = 3306;
$user = 'root';
$pass = '';
$db = 'sistema_web';

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = '';

// Estadísticas
$total_ventas = $conn->query("SELECT SUM(total) as total FROM comercio")->fetch_assoc()['total'] ?? 0;
$clientes_unicos = $conn->query("SELECT COUNT(DISTINCT cliente_email) as total FROM comercio")->fetch_assoc()['total'] ?? 0;
$campanas_activas = $conn->query("SELECT COUNT(*) as total FROM campañas WHERE estado = 'Enviada'")->fetch_assoc()['total'] ?? 0;
$servicios_resueltos = $conn->query("SELECT COUNT(*) as total FROM servicio WHERE estado = 'Resuelto'")->fetch_assoc()['total'] ?? 0;

$conn->close();
?>
    <br>
    <br>
    <div class="main-container">
        <main class="content">
            <section class="module-marketing">
                <header class="module-header">
                    <h1>Gestión de Datos</h1>
                    <p>Analiza estadísticas de tu e-commerce de tenis deportivos.</p>
                </header>

                <?php if ($mensaje): ?>
                    <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
                <?php endif; ?>

                <div class="campaign-table-section">
                    <h2><i class="fas fa-chart-line"></i> Estadísticas</h2>
                    <div class="stats-container">
                        <div class="stat-box">
                            <h3>Ventas Totales</h3>
                            <p>$<?php echo number_format($total_ventas, 2); ?> (hasta 04:47 PM CST, 08/10/2025)</p>
                        </div>
                        <div class="stat-box">
                            <h3>Clientes Únicos</h3>
                            <p><?php echo $clientes_unicos; ?></p>
                        </div>
                        <div class="stat-box">
                            <h3>Campañas Activas</h3>
                            <p><?php echo $campanas_activas; ?></p>
                        </div>
                        <div class="stat-box">
                            <h3>Servicios Resueltos</h3>
                            <p><?php echo $servicios_resueltos; ?></p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>