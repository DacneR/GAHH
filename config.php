<?php
// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', '/var/log/apache2/php_errors.log');

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'gahh_user');
define('DB_PASS', 'gahh_password_2026');
define('DB_NAME', 'certificados_hash');

// Crear conexión con manejo de errores mejorado
function getDBConnection() {
    try {
        // Intentar conexión
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Verificar errores de conexión
        if ($conn->connect_error) {
            error_log("Error de conexión MySQL: " . $conn->connect_error);
            throw new Exception("Error de conexión a la base de datos: " . $conn->connect_error);
        }
        
        // Configurar charset
        if (!$conn->set_charset("utf8mb4")) {
            error_log("Error al establecer charset: " . $conn->error);
        }
        
        return $conn;
        
    } catch (Exception $e) {
        error_log("Excepción en getDBConnection: " . $e->getMessage());
        die("<h2>Error de Base de Datos</h2><p>No se pudo conectar a la base de datos. Verifica la configuración.</p><p>Error: " . htmlspecialchars($e->getMessage()) . "</p>");
    }
}

// Función para verificar la conexión
function testDBConnection() {
    try {
        $conn = getDBConnection();
        $result = $conn->query("SELECT 1");
        $conn->close();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
