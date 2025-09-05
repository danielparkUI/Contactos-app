-- ================================
-- ARCHIVO: database.sql
-- ================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS agenda 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE agenda;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de contactos
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    celular VARCHAR(20) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_contacts (user_id),
    INDEX idx_contact_search (user_id, nombre, apellido, correo)
);

-- Insertar datos de prueba (opcional)
INSERT INTO users (nombre, email, password) VALUES
('Administrador', 'admin@agenda.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'), -- password: password
('Usuario Demo', 'demo@agenda.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Contactos de ejemplo para el usuario demo (ID 2)
INSERT INTO contacts (user_id, nombre, apellido, celular, correo) VALUES
(2, 'María', 'García', '+57 300 123 4567', 'maria.garcia@email.com'),
(2, 'Carlos', 'López', '+57 301 234 5678', 'carlos.lopez@email.com'),
(2, 'Ana', 'Martínez', '+57 302 345 6789', 'ana.martinez@email.com'),
(2, 'Luis', 'Rodríguez', '+57 303 456 7890', 'luis.rodriguez@email.com'),
(2, 'Carmen', 'Fernández', '+57 304 567 8901', 'carmen.fernandez@email.com');