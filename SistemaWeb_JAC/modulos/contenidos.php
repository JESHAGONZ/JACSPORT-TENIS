<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenidos - CRM Tenis Deportivos</title>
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
$contenidos = [];

$sql = "SELECT * FROM contenidos ORDER BY fecha_publicacion DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $contenidos[] = $row;
    }
}

if (isset($_POST['guardar_contenido'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $estado = $_POST['estado'] ?? 'Borrador';

    if ($titulo && $contenido && $categoria) {
        $stmt = $conn->prepare("INSERT INTO contenidos (titulo, contenido, categoria, estado) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $titulo, $contenido, $categoria, $estado);
        
        if ($stmt->execute()) {
            $mensaje = "Contenido guardado exitosamente.";
            $result = $conn->query($sql);
            $contenidos = [];
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $contenidos[] = $row;
                }
            }
        } else {
            $mensaje = "Error al guardar el contenido: " . $stmt->error;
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
                    <h1>Gestión de Contenidos</h1>
                    <p>Crea y gestiona contenido para tu sitio web, redes sociales y promociones.</p>
                </header>

                <?php if ($mensaje): ?>
                    <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
                <?php endif; ?>

                <div class="campaign-form-section">
                    <h2><i class="fas fa-pen"></i> Crear Nuevo Contenido</h2>
                    <form method="POST" class="campaign-form">
                        <div class="form-group">
                            <label for="titulo">Título del Contenido:</label>
                            <input type="text" id="titulo" name="titulo" required placeholder="Ej: Top 5 Tenis para Running 2025">
                        </div>
                        <div class="form-group">
                            <label for="contenido">Contenido:</label>
                            <textarea id="contenido" name="contenido" rows="4" required placeholder="Ej: Descubre los mejores tenis para correr..."></textarea>
                        </div>
                        <div class="form-group">
                            <label for="categoria">Categoría:</label>
                            <select id="categoria" name="categoria" required>
                                <option value="">Selecciona...</option>
                                <option value="Blog">Blog</option>
                                <option value="Redes Sociales">Redes Sociales</option>
                                <option value="Promociones">Promociones</option>
                                <option value="Guías">Guías</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="estado">Estado:</label>
                            <select id="estado" name="estado">
                                <option value="Borrador">Borrador</option>
                                <option value="Publicado">Publicado</option>
                                <option value="Archivado">Archivado</option>
                            </select>
                        </div>
                        <button type="submit" name="guardar_contenido" class="btn-primary"><i class="fas fa-save"></i> Guardar Contenido</button>
                    </form>
                </div>

                <div class="campaign-table-section">
                    <h2><i class="fas fa-list"></i> Contenidos Creados</h2>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Categoría</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($contenidos)): ?>
                                <tr><td colspan="5" style="text-align: center; color: #ccc;">No hay contenidos creados aún. Crea uno arriba.</td></tr>
                            <?php else: ?>
                                <?php foreach ($contenidos as $cont): ?>
                                    <tr>
                                        <td><?php echo $cont['id']; ?></td>
                                        <td><?php echo htmlspecialchars($cont['titulo']); ?></td>
                                        <td><?php echo htmlspecialchars($cont['categoria']); ?></td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($cont['fecha_publicacion'])); ?></td>
                                        <td><span class="status-badge"><?php echo htmlspecialchars($cont['estado']); ?></span></td>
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