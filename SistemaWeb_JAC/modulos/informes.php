<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informes - CRM Tenis Deportivos</title>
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
$informe = '';

// Guardar informe
if ((isset($_POST['guardar_informe']) || isset($_POST['guardar_informe_resultado'])) && isset($_POST['informe_generado'])) {
    $tipo_informe = $_POST['tipo_informe'] ?? 'desconocido';
    $informe = $_POST['informe_generado'] ?? '';
    echo "<!-- Depuración: tipo_informe=$tipo_informe, informe=$informe -->"; // Depuración opcional, visible en el código fuente
    $stmt = $conn->prepare("INSERT INTO informes (tipo_informe, contenido) VALUES (?, ?)");
    if ($stmt === false) {
        $mensaje = "Error al preparar la consulta: " . $conn->error;
    } else {
        $stmt->bind_param("ss", $tipo_informe, $informe);
        if ($stmt->execute()) {
            $mensaje = "Informe guardado exitosamente.";
        } else {
            $mensaje = "Error al ejecutar la consulta: " . $stmt->error;
        }
    }
    $stmt->close();
}

// Generar informe
if (isset($_POST['generar_informe'])) {
    $tipo_informe = $_POST['tipo_informe'] ?? 'ventas';

    switch ($tipo_informe) {
        case 'ventas':
            $total_ventas = $conn->query("SELECT SUM(total) as total, COUNT(*) as pedidos FROM comercio")->fetch_assoc();
            $informe = "Total de ventas: $" . number_format($total_ventas['total'] ?? 0, 2) . ", Pedidos: " . ($total_ventas['pedidos'] ?? 0) . " (hasta 05:15 PM CST, 08/10/2025)";
            break;
        case 'campanas':
            $campanas_enviadas = $conn->query("SELECT COUNT(*) as total FROM campañas WHERE estado = 'Enviada'")->fetch_assoc()['total'] ?? 0;
            $segmento_mas_usado = $conn->query("SELECT segmento, COUNT(*) as count FROM campañas GROUP BY segmento ORDER BY count DESC LIMIT 1")->fetch_assoc()['segmento'] ?? 'N/A';
            $informe = "Campañas enviadas: $campanas_enviadas, Segmento más usado: $segmento_mas_usado";
            break;
        case 'servicio':
            $total_solicitudes = $conn->query("SELECT COUNT(*) as total FROM servicio")->fetch_assoc()['total'] ?? 0;
            $resueltas = $conn->query("SELECT COUNT(*) as total FROM servicio WHERE estado = 'Resuelto'")->fetch_assoc()['total'] ?? 0;
            $informe = "Solicitudes totales: $total_solicitudes, Resueltas: $resueltas";
            break;
        case 'clientes':
            $clientes_unicos = $conn->query("SELECT COUNT(DISTINCT cliente_email) as total FROM comercio")->fetch_assoc()['total'] ?? 0;
            $compra_promedio = $conn->query("SELECT AVG(total) as promedio FROM comercio")->fetch_assoc()['promedio'] ?? 0;
            $informe = "Clientes únicos: $clientes_unicos, Compra promedio: $" . number_format($compra_promedio, 2);
            break;
    }
}

// Mostrar informes guardados
$informes_guardados = [];
$result = $conn->query("SELECT * FROM informes ORDER BY fecha_generacion DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $informes_guardados[] = $row;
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
                    <h1>Gestión de Informes</h1>
                    <p>Genera y analiza reportes de tu e-commerce de tenis deportivos.</p>
                </header>

                <?php if ($mensaje): ?>
                    <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
                <?php endif; ?>

                <div class="campaign-form-section">
                    <h2><i class="fas fa-file-alt"></i> Generar Informe</h2>
                    <form method="POST" class="campaign-form">
                        <div class="form-group">
                            <label for="tipo_informe">Tipo de Informe:</label>
                            <select id="tipo_informe" name="tipo_informe" required>
                                <option value="ventas">Ventas</option>
                                <option value="campanas">Campañas</option>
                                <option value="servicio">Servicio</option>
                                <option value="clientes">Clientes</option>
                            </select>
                        </div>
                        <button type="submit" name="generar_informe" class="btn-primary"><i class="fas fa-chart-pie"></i> Generar Informe</button>
                        <?php if ($informe): ?>
                            <div class="informe-result">
                                <h3>Resultado:</h3>
                                <p><?php echo htmlspecialchars($informe); ?></p>
                                <input type="hidden" name="informe_generado" value="<?php echo htmlspecialchars($informe); ?>">
                                <input type="hidden" name="tipo_informe" value="<?php echo htmlspecialchars($tipo_informe); ?>">
                                <button type="submit" name="guardar_informe_resultado" class="btn-primary"><i class="fas fa-save"></i> Guardar Informe</button>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="campaign-table-section">
                    <h2><i class="fas fa-list"></i> Informes Guardados</h2>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tipo de Informe</th>
                                <th>Contenido</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($informes_guardados)): ?>
                                <tr><td colspan="4" style="text-align: center; color: #ccc;">No hay informes guardados aún.</td></tr>
                            <?php else: ?>
                                <?php foreach ($informes_guardados as $informe_guardado): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($informe_guardado['id']); ?></td>
                                        <td><?php echo htmlspecialchars($informe_guardado['tipo_informe']); ?></td>
                                        <td><?php echo htmlspecialchars($informe_guardado['contenido']); ?></td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($informe_guardado['fecha_generacion'])); ?></td>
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