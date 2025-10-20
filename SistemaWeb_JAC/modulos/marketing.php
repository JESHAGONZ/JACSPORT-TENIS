<?php
$host = 'localhost';
$port = 3306;
$user = 'root'; // Cambia a tu usuario de MySQL
$pass = ''; // Cambia a tu contraseña de MySQL
$db = 'sistema_web';

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = '';
$campañas = [];

// Obtener campañas existentes
$sql = "SELECT * FROM campañas ORDER BY fecha_creacion DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $campañas[] = $row;
    }
}

// Manejar el envío del formulario
if (isset($_POST['crear_campaña'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $segmento = trim($_POST['segmento'] ?? '');

    if ($titulo && $contenido && $segmento) {
        $stmt = $conn->prepare("INSERT INTO campañas (titulo, contenido, segmento) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $titulo, $contenido, $segmento);
        
        if ($stmt->execute()) {
            $mensaje = "Campaña creada exitosamente.";
            // Refrescar la lista de campañas
            $result = $conn->query($sql);
            $campañas = [];
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $campañas[] = $row;
                }
            }
        } else {
            $mensaje = "Error al crear la campaña: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $mensaje = "Por favor, completa todos los campos requeridos.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing - CRM Tenis Deportivos</title>
    <link rel="stylesheet" href="css/auth-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <br>
    <br>
    <div class="main-container">
        <main class="content">
            <section class="module-marketing">
                <header class="module-header">
                    <h1>Gestión de Campañas de Marketing</h1>
                    <p>Crea y gestiona campañas de email para promocionar tenis deportivos.</p>
                </header>

                <!-- Mensaje de éxito/error -->
                <?php if ($mensaje): ?>
                    <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
                <?php endif; ?>

                <!-- Tu Formulario Exacto (se guarda en BD) -->
                <div class="campaign-form-section">
                    <h2><i class="fas fa-envelope"></i> Crear Nueva Campaña</h2>
                    <form method="POST" class="campaign-form">
                        <div class="form-group">
                            <label for="titulo">Título de la Campaña:</label>
                            <input type="text" id="titulo" name="titulo" required placeholder="Ej: ¡20% off en Nike Air Max!">
                        </div>
                        <div class="form-group">
                            <label for="contenido">Contenido:</label>
                            <textarea id="contenido" name="contenido" rows="4" required placeholder="Ej: Descubre nuestros nuevos tenis running..."></textarea>
                        </div>
<div class="form-group">
    <label for="segmento">Segmento de Audiencia:</label>
    <select id="segmento" name="segmento" required>
        <option value="">Selecciona...</option>
        <option value="Runners Jóvenes">Runners</option>
        <option value="Baloncesto">Baloncesto</option>
        <option value="Volleybal">Volleybal</option>
        <option value="Tenis">Tenis</option>
        <option value="Box">Box</option>
        <option value="Gym">Gym</option>
        <option value="Toda la tienda">Toda la tienda</option>
    </select>
</div>
                        <button type="submit" name="crear_campaña" class="btn-primary"><i class="fas fa-paper-plane"></i> Crear y Enviar</button>
                    </form>
                </div>

                <!-- Tabla de Campañas Creadas (columnas exactas que pediste) -->
                <div class="campaign-table-section">
                    <h2><i class="fas fa-list"></i> Campañas Creadas</h2>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Segmento</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($campañas)): ?>
                                <tr><td colspan="5" style="text-align: center; color: #ccc;">No hay campañas creadas aún. Crea una arriba.</td></tr>
                            <?php else: ?>
                                <?php foreach ($campañas as $camp): ?>
                                    <tr>
                                        <td><?php echo $camp['id']; ?></td>
                                        <td><?php echo htmlspecialchars($camp['titulo']); ?></td>
                                        <td><?php echo htmlspecialchars($camp['segmento']); ?></td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($camp['fecha_creacion'])); ?></td>
                                        <td><span class="status-badge"><?php echo htmlspecialchars($camp['estado']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="social-section">
                    <div class="social-buttons">
                        <a href="#" class="social-btn facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="#" class="social-btn instagram"><i class="fab fa-instagram"></i> Instagram</a>
                        <a href="#" class="social-btn twitter"><i class="fab fa-twitter"></i> Twitter</a>
                        <a href="#" class="social-btn tiktok"><i class="fab fa-tiktok"></i> TikTok</a>
                    </div>
                </div>
            </section>
        </main>
    </div>
            <div class="brands-grid">
                <img src="img/nike.png" alt="Nike" class="brand-logo">
                <img src="img/adidas.png" alt="Adidas" class="brand-logo">
                <img src="img/pumas.png" alt="Puma" class="brand-logo">
                <img src="img/on.png" alt="On Cloud" class="brand-logo">
                <img src="img/mizuno.png" alt="Mizuno" class="brand-logo">
                <img src="img/asics.png" alt="Asics" class="brand-logo">
                <img src="img/reebok.png" alt="Reebok" class="brand-logo">
                <img src="img/newb.png" alt="New Balance" class="brand-logo">
         </div>
</body>
</html>