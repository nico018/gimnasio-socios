CREATE DATABASE IF NOT EXISTS crm_gimnasio CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE crm_gimnasio;

DROP TABLE IF EXISTS auditoria;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS socios;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre_usuario VARCHAR(50) UNIQUE NOT NULL,
  clave_hash VARCHAR(255) NOT NULL,
  rol ENUM('Admin','Operador') NOT NULL DEFAULT 'Admin',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Temporal: 'password'. Luego ejecutar instalar_admin.php para fijar 'nico123'
INSERT INTO usuarios (nombre_usuario, clave_hash, rol)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin');

CREATE TABLE socios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  telefono VARCHAR(30),
  plan ENUM('Basico','Full','Premium') DEFAULT 'Basico',
  estado ENUM('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
  fecha_alta DATE NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_socios_email (email),
  INDEX idx_socios_estado (estado)
);

CREATE TABLE auditoria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL,
  accion ENUM('CREAR','ACTUALIZAR','ELIMINAR','ESTADO') NOT NULL,
  socio_id INT,
  detalle TEXT,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_auditoria_accion ON auditoria(accion);
