-- Database Schema for Sistema-Farmacia
-- Target DBMS: MySQL / MariaDB

CREATE DATABASE IF NOT EXISTS `farmacia` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `farmacia`;

-- Drop existing tables in reverse dependency order
DROP TABLE IF EXISTS `detallecompra`;
DROP TABLE IF EXISTS `productos`;
DROP TABLE IF EXISTS `usuarios`;

-- Table: usuarios
CREATE TABLE `usuarios` (
  `id_user` INT(11) NOT NULL AUTO_INCREMENT,
  `usuario` VARCHAR(50) NOT NULL UNIQUE,
  `Nombre` VARCHAR(50) NOT NULL,
  `apellido` VARCHAR(50) NOT NULL,
  `correo` VARCHAR(100) NOT NULL UNIQUE,
  `contra` VARCHAR(255) NOT NULL,
  `rango` VARCHAR(20) NOT NULL DEFAULT 'usuario',
  `direccion` VARCHAR(255) DEFAULT NULL,
  `telefono` VARCHAR(20) DEFAULT NULL,
  `cedula` VARCHAR(20) DEFAULT NULL,
  `fotoU` VARCHAR(255) DEFAULT NULL,
  `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: productos
CREATE TABLE `productos` (
  `id_producto` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre_producto` VARCHAR(100) NOT NULL,
  `imagen` VARCHAR(255) DEFAULT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `precio` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `stock_disponible` INT(11) NOT NULL DEFAULT 0,
  `categoria` VARCHAR(50) NOT NULL,
  `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_producto`),
  INDEX `idx_categoria` (`categoria`),
  INDEX `idx_nombre_producto` (`nombre_producto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: detallecompra
CREATE TABLE `detallecompra` (
  `id_detalle` INT(11) NOT NULL AUTO_INCREMENT,
  `D_usuario` VARCHAR(100) NOT NULL,
  `fecha` DATE NOT NULL,
  `id_usuario` INT(11) NOT NULL,
  `id_producto` INT(11) DEFAULT NULL,
  `cantidad` INT(11) NOT NULL DEFAULT 1,
  `productos` LONGTEXT DEFAULT NULL,
  `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detalle`),
  INDEX `idx_id_usuario` (`id_usuario`),
  CONSTRAINT `fk_detallecompra_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Seeds
-- Note: 'password123' hashed with BCRYPT
INSERT INTO `usuarios` (`id_user`, `usuario`, `Nombre`, `apellido`, `correo`, `contra`, `rango`, `direccion`, `telefono`, `cedula`) VALUES
(1, 'admin', 'Administrador', 'Farmacia', 'admin@farmacia.local', '$2y$10$e8Tj4p0FwQsm1kI3Zc5DzeL2l9Fbv0V4q8O3z8uR9j7v2n1j4Fv6e', 'administrador', 'Av. Principal 123', '0999999999', '1712345678'),
(2, 'cliente', 'Carlos', 'Cliente', 'cliente@farmacia.local', '$2y$10$e8Tj4p0FwQsm1kI3Zc5DzeL2l9Fbv0V4q8O3z8uR9j7v2n1j4Fv6e', 'usuario', 'Calle Secundaria 456', '0988888888', '1787654321');

INSERT INTO `productos` (`id_producto`, `nombre_producto`, `imagen`, `descripcion`, `precio`, `stock_disponible`, `categoria`) VALUES
(1, 'Paracetamol 500mg', 'paracetamol.jpg', 'Alivio eficaz para el dolor de cabeza y fiebre leve a moderada.', 1.50, 100, 'Analgésicos'),
(2, 'Ibuprofeno 400mg', 'ibuprofeno.jpg', 'Antiinflamatorio no esteroideo indicado para dolores musculares.', 2.25, 80, 'Antiinflamatorios'),
(3, 'Amoxicilina 500mg', 'amoxicilina.jpg', 'Antibiótico de amplio espectro para infecciones respiratorias.', 4.50, 50, 'Antibióticos'),
(4, 'Vitamina C 1000mg', 'vitamina_c.jpg', 'Suplemento antioxidante que fortalece el sistema inmunológico.', 6.00, 60, 'Vitaminas'),
(5, 'Alcohol Antiséptico 70%', 'alcohol.jpg', 'Desinfectante para uso tópico y limpieza de superficies cutáneas.', 1.80, 120, 'Cuidado Personal');
