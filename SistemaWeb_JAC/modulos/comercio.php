<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comercio - CRM Tenis Deportivos</title>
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
$pedidos = [];

$sql = "SELECT * FROM comercio ORDER BY fecha_pedido DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pedidos[] = $row;
    }
}

if (isset($_POST['registrar_pedido'])) {
    $numero_pedido = trim($_POST['numero_pedido'] ?? '');
    $cliente_nombre = trim($_POST['cliente_nombre'] ?? '');
    $cliente_email = trim($_POST['cliente_email'] ?? '');
    $cliente_direccion = trim($_POST['cliente_direccion'] ?? '');
    $total = trim($_POST['total'] ?? '');
    $estado = $_POST['estado'] ?? 'Pendiente';

    if ($numero_pedido && $cliente_nombre && $cliente_email && $total) {
        $stmt = $conn->prepare("INSERT INTO comercio (numero_pedido, cliente_nombre, cliente_email, cliente_direccion, total, estado) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssd", $numero_pedido, $cliente_nombre, $cliente_email, $cliente_direccion, $total, $estado);
        
        if ($stmt->execute()) {
            $mensaje = "Pedido registrado exitosamente.";
            $result = $conn->query($sql);
            $pedidos = [];
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $pedidos[] = $row;
                }
            }
        } else {
            $mensaje = "Error al registrar el pedido: " . $stmt->error;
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
                    <h1>Gestión de Comercio</h1>
                    <p>Registra y gestiona pedidos de tu tienda en línea de tenis deportivos.</p>
                </header>

                <?php if ($mensaje): ?>
                    <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
                <?php endif; ?>

                <div class="campaign-form-section">
                    <h2><i class="fas fa-shopping-cart"></i> Registrar Nuevo Pedido</h2>
                    <form method="POST" class="campaign-form">
                        <div class="form-group">
                            <label for="numero_pedido">Número de Pedido:</label>
                            <input type="text" id="numero_pedido" name="numero_pedido" required placeholder="Ej: #001">
                        </div>
                        <div class="form-group">
                            <label for="cliente_nombre">Nombre del Cliente:</label>
                            <input type="text" id="cliente_nombre" name="cliente_nombre" required placeholder="Ej: Juan Pérez">
                        </div>
                        <div class="form-group">
                            <label for="cliente_email">Email del Cliente:</label>
                            <input type="email" id="cliente_email" name="cliente_email" required placeholder="Ej: juan@email.com">
                        </div>
                        <div class="form-group">
                            <label for="cliente_direccion">Dirección:</label>
                            <textarea id="cliente_direccion" name="cliente_direccion" placeholder="Ej: Av. Central 456"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="total">Total ($):</label>
                            <input type="number" step="0.01" id="total" name="total" required placeholder="Ej: 240.00">
                        </div>
                        <div class="form-group">
                            <label for="estado">Estado:</label>
                            <select id="estado" name="estado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Pagado">Pagado</option>
                                <option value="Enviado">Enviado</option>
                                <option value="Entregado">Entregado</option>
                                <option value="Cancelado">Cancelado</option>
                            </select>
                        </div>
                        <button type="submit" name="registrar_pedido" class="btn-primary"><i class="fas fa-save"></i> Registrar Pedido</button>
                    </form>
                </div>

                <div class="campaign-table-section">
                    <h2><i class="fas fa-list"></i> Pedidos Registrados</h2>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Número de Pedido</th>
                                <th>Cliente</th>
                                <th>Email</th>
                                <th>Dirección</th>
                                <th>Total</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pedidos)): ?>
                                <tr><td colspan="8" style="text-align: center; color: #ccc;">No hay pedidos registrados aún. Registra uno arriba.</td></tr>
                            <?php else: ?>
                                <?php foreach ($pedidos as $pedido): ?>
                                    <tr>
                                        <td><?php echo $pedido['id']; ?></td>
                                        <td><?php echo htmlspecialchars($pedido['numero_pedido']); ?></td>
                                        <td><?php echo htmlspecialchars($pedido['cliente_nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($pedido['cliente_email']); ?></td>
                                        <td><?php echo htmlspecialchars($pedido['cliente_direccion'] ?? 'N/A'); ?></td>
                                        <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($pedido['fecha_pedido'])); ?></td>
                                        <td><span class="status-badge"><?php echo htmlspecialchars($pedido['estado']); ?></span></td>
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