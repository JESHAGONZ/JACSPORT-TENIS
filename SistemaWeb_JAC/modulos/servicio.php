<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicio - CRM Tenis Deportivos</title>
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
$servicios = [];

$sql = "SELECT * FROM servicio ORDER BY fecha_solicitud DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $servicios[] = $row;
    }
}

if (isset($_POST['registrar_servicio'])) {
    $numero_ticket = trim($_POST['numero_ticket'] ?? '');
    $cliente_nombre = trim($_POST['cliente_nombre'] ?? '');
    $cliente_email = trim($_POST['cliente_email'] ?? '');
    $tipo_servicio = $_POST['tipo_servicio'] ?? 'Consulta';
    $descripcion = trim($_POST['descripcion'] ?? '');
    $estado = $_POST['estado'] ?? 'Pendiente';
    $notas = trim($_POST['notas'] ?? '');

    if ($numero_ticket && $cliente_nombre && $cliente_email && $descripcion) {
        $stmt = $conn->prepare("INSERT INTO servicio (numero_ticket, cliente_nombre, cliente_email, tipo_servicio, descripcion, estado, notas) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $numero_ticket, $cliente_nombre, $cliente_email, $tipo_servicio, $descripcion, $estado, $notas);
        
        if ($stmt->execute()) {
            $mensaje = "Servicio registrado exitosamente.";
            $result = $conn->query($sql);
            $servicios = [];
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $servicios[] = $row;
                }
            }
        } else {
            $mensaje = "Error al registrar el servicio: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $mensaje = "Por favor, completa todos los campos requeridos.";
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
                    <h1>Gestión de Servicio</h1>
                    <p>Registra y gestiona consultas, devoluciones y garantías de tus clientes.</p>
                </header>

                <?php if ($mensaje): ?>
                    <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
                <?php endif; ?>

                <div class="campaign-form-section">
                    <h2><i class="fas fa-headset"></i> Registrar Nuevo Servicio</h2>
                    <form method="POST" class="campaign-form">
                        <div class="form-group">
                            <label for="numero_ticket">Número de Ticket:</label>
                            <input type="text" id="numero_ticket" name="numero_ticket" required placeholder="Ej: #S001">
                        </div>
                        <div class="form-group">
                            <label for="cliente_nombre">Nombre del Cliente:</label>
                            <input type="text" id="cliente_nombre" name="cliente_nombre" required placeholder="Ej: Ana Gómez">
                        </div>
                        <div class="form-group">
                            <label for="cliente_email">Email del Cliente:</label>
                            <input type="email" id="cliente_email" name="cliente_email" required placeholder="Ej: ana@email.com">
                        </div>
                        <div class="form-group">
                            <label for="tipo_servicio">Tipo de Servicio:</label>
                            <select id="tipo_servicio" name="tipo_servicio">
                                <option value="Consulta">Consulta</option>
                                <option value="Devolución">Devolución</option>
                                <option value="Garantía">Garantía</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripción:</label>
                            <textarea id="descripcion" name="descripcion" required placeholder="Ej: Problema con el envío"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="estado">Estado:</label>
                            <select id="estado" name="estado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="En proceso">En proceso</option>
                                <option value="Resuelto">Resuelto</option>
                                <option value="Cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="notas">Notas:</label>
                            <textarea id="notas" name="notas" placeholder="Ej: Se contactó al cliente"></textarea>
                        </div>
                        <button type="submit" name="registrar_servicio" class="btn-primary"><i class="fas fa-save"></i> Registrar Servicio</button>
                    </form>
                </div>

                <div class="campaign-table-section">
                    <h2><i class="fas fa-list"></i> Servicios Registrados</h2>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Número de Ticket</th>
                                <th>Cliente</th>
                                <th>Email</th>
                                <th>Tipo de Servicio</th>
                                <th>Descripción</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Notas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($servicios)): ?>
                                <tr><td colspan="9" style="text-align: center; color: #ccc;">No hay servicios registrados aún. Registra uno arriba.</td></tr>
                            <?php else: ?>
                                <?php foreach ($servicios as $servicio): ?>
                                    <tr>
                                        <td><?php echo $servicio['id']; ?></td>
                                        <td><?php echo htmlspecialchars($servicio['numero_ticket']); ?></td>
                                        <td><?php echo htmlspecialchars($servicio['cliente_nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($servicio['cliente_email']); ?></td>
                                        <td><?php echo htmlspecialchars($servicio['tipo_servicio']); ?></td>
                                        <td><?php echo htmlspecialchars($servicio['descripcion']); ?></td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($servicio['fecha_solicitud'])); ?></td>
                                        <td><span class="status-badge"><?php echo htmlspecialchars($servicio['estado']); ?></span></td>
                                        <td><?php echo htmlspecialchars($servicio['notas'] ?? 'N/A'); ?></td>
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