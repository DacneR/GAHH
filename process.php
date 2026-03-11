<?php
session_start();
require_once 'config.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descripcion = $_POST['descripcion'] ?? '';
    
    // Verificar que se subió un archivo
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = 'Error al subir el archivo';
        header('Location: dashboard.php');
        exit();
    }
    
    $archivo = $_FILES['archivo'];
    $nombre_archivo = $archivo['name'];
    $tmp_name = $archivo['tmp_name'];
    
    // Generar hash SHA-256 del archivo
    $hash_sha256 = hash_file('sha256', $tmp_name);
    
    // Guardar en la base de datos
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO archivos_certificados (nombre_archivo, hash_sha256, descripcion) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre_archivo, $hash_sha256, $descripcion);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Certificado hash generado exitosamente';
    } else {
        $_SESSION['error'] = 'Error al guardar en la base de datos: ' . $conn->error;
    }
    
    $stmt->close();
    $conn->close();
}

header('Location: dashboard.php');
exit();
?>
