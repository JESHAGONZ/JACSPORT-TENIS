<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas - CRM Tenis Deportivos</title>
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
$total_ventas = 0;
$top_pedidos = []; // Cambiamos a top pedidos en lugar de productos
$fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : date('Y-m-d', strtotime('-7 days'));
$fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : date('Y-m-d');

$where_clause = "WHERE fecha_pedido >= '$fecha_inicio 00:00:00' AND fecha_pedido <= '$fecha_fin 23:59:59'";
$result = $conn->query("SELECT SUM(total) as total FROM comercio $where_clause");
if ($result) {
    $total_ventas = $result->fetch_assoc()['total'] ?? 0;
}

$result = $conn->query("SELECT numero_pedido, total as total_ventas FROM comercio $where_clause ORDER BY total_ventas DESC LIMIT 3");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $top_pedidos[] = $row;
    }
}

$conn->close();
?>
    <br>
    <br>
    <div class="main-container">
        <main class="content">
            <section class="module-marketing">
                <header class="module-header">
                    <h1>Gestión de Ventas</h1>
                    <p>Analiza las ventas de tu e-commerce de tenis deportivos.</p>
                </header>

                <?php if ($mensaje): ?>
                    <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
                <?php endif; ?>

                <div class="campaign-form-section">
                    <h2><i class="fas fa-chart-bar"></i> Filtros de Ventas</h2>
                    <form method="POST" class="campaign-form">
                        <div class="form-group">
                            <label for="fecha_inicio">Fecha Inicio:</label>
                            <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="fecha_fin">Fecha Fin:</label>
                            <input type="date" id="fecha_fin" name="fecha_fin" value="<?php echo $fecha_fin; ?>" required>
                        </div>
                        <button type="submit" name="filtrar_ventas" class="btn-primary"><i class="fas fa-filter"></i> Filtrar</button>
                    </form>
                </div>

                <div class="campaign-table-section">
                    <h2><i class="fas fa-dollar-sign"></i> Estadísticas de Ventas</h2>
                    <div class="stats-container">
                        <div class="stat-box">
                            <h3>Ingresos Totales</h3>
                            <p>$<?php echo number_format($total_ventas, 2); ?> (del <?php echo $fecha_inicio; ?> al <?php echo $fecha_fin; ?>)</p>
                        </div>
                    </div>
                    <h3>Top 3 Pedidos Más Valiosos</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Número de Pedido</th>
                                <th>Total Vendido</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($top_pedidos)): ?>
                                <tr><td colspan="2" style="text-align: center; color: #ccc;">No hay datos de ventas en este rango.</td></tr>
                            <?php else: ?>
                                <?php foreach ($top_pedidos as $index => $pedido): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($pedido['numero_pedido']); ?></td>
                                        <td>$<?php echo number_format($pedido['total_ventas'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>