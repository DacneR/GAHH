-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS certificados_hash CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE certificados_hash;

-- Tabla para almacenar los archivos certificados
CREATE TABLE IF NOT EXISTS archivos_certificados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_archivo VARCHAR(255) NOT NULL,
    hash_sha256 VARCHAR(64) NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_hash (hash_sha256),
    INDEX idx_fecha (fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
