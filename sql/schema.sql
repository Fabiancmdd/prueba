-- Sistema de Control y Seguimiento de Participación
-- Base de datos: sistema_participacion

CREATE DATABASE IF NOT EXISTS sistema_participacion
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sistema_participacion;

-- Tabla de usuarios/participantes
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(255) NOT NULL,
    carnet_identidad VARCHAR(50) UNIQUE NOT NULL,
    fecha_nacimiento DATE NULL,
    telefono VARCHAR(20) NULL,
    email VARCHAR(255) NULL,
    recinto_votacion VARCHAR(255) NULL,
    mesa_votacion VARCHAR(50) NULL,
    participacion_presencial TINYINT(1) DEFAULT 0,
    participacion_monetario TINYINT(1) DEFAULT 0,
    participacion_especie TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre_completo),
    INDEX idx_carnet (carnet_identidad),
    INDEX idx_recinto (recinto_votacion),
    INDEX idx_mesa (mesa_votacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de asistencias
CREATE TABLE IF NOT EXISTS asistencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha DATE NOT NULL,
    turno ENUM('manana', 'tarde', 'noche') NOT NULL,
    observaciones TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_fecha (fecha),
    INDEX idx_turno (turno),
    UNIQUE KEY unique_asistencia (usuario_id, fecha, turno)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
