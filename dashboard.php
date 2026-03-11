<?php
// Habilitar reporte de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// Iniciar sesión con manejo de errores
if (session_status() === PHP_SESSION_NONE) {
    if (!session_start()) {
        die("<h2>Error de Sesión</h2><p>No se pudo iniciar la sesión. Verifica los permisos de /var/lib/php/sessions</p>");
    }
}

require_once 'config.php';

// Verificar autenticación con logging
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    error_log("Acceso denegado al dashboard - Sesión no válida");
    header('Location: index.php');
    exit();
}

// Log de acceso exitoso
error_log("Usuario accedió al dashboard: " . ($_SESSION['admin_username'] ?? 'desconocido'));

// Obtener archivos certificados con manejo de errores
$conn = null;
$result = null;
$error_message = '';

try {
    $conn = getDBConnection();
    
    // Ejecutar consulta
    $result = $conn->query("SELECT * FROM archivos_certificados ORDER BY fecha_creacion DESC");
    
    if ($result === false) {
        throw new Exception("Error en la consulta: " . $conn->error);
    }
    
} catch (Exception $e) {
    error_log("Error en dashboard.php: " . $e->getMessage());
    $error_message = "Error al cargar los archivos: " . htmlspecialchars($e->getMessage());
}


?>

<?php
if ($conn) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Certificados Hash</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .header {
            background: #667eea;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 24px;
        }

        .logout-btn {
            background: #764ba2;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #5a3a7d;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .upload-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .upload-section h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }

        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px dashed #667eea;
            border-radius: 5px;
            background: #f9f9ff;
        }

        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
        }

        textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        button {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #5568d3;
        }

        .files-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .files-section h2 {
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .hash-cell {
            font-family: monospace;
            font-size: 12px;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .debug-info {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>


<body>
    <div class="header">
        <h1>📁 Sistema de Certificados Hash</h1>
        <div>
            <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Usuario'); ?></span>
            <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <?php if ($error_message): ?>
            <div class="error">
                <strong>⚠️ Error:</strong> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="upload-section">
            <h2>Subir Archivo y Generar Certificado Hash</h2>
            <form action="process.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="archivo">Seleccionar Archivo</label>
                    <input type="file" id="archivo" name="archivo" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción del Archivo</label>
                    <textarea id="descripcion" name="descripcion" placeholder="Ingrese una breve descripción del archivo..." required></textarea>
                </div>
                <button type="submit">Generar Certificado Hash</button>
            </form>
        </div>

        <div class="files-section">
            <h2>Archivos Certificados</h2>
            <?php if ($result && $result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre Archivo</th>
                            <th>Hash SHA-256</th>
                            <th>Descripción</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_archivo']); ?></td>
                                <td class="hash-cell" title="<?php echo htmlspecialchars($row['hash_sha256']); ?>">
                                    <?php echo htmlspecialchars($row['hash_sha256']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_creacion'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No hay archivos certificados aún.</p>
                <?php endif; ?>
            </div>
        </div>
    </body>
    </html>
</html>
