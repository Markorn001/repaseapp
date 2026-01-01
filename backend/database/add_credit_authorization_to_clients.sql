-- Agregar campos de autorización de crédito a la tabla clients
-- Solo administradores y supervisores pueden gestionar estos campos

USE `cotizador`;

-- Agregar campos de crédito autorizado
ALTER TABLE `clients` 
ADD COLUMN `credit_authorized` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Indica si el cliente tiene crédito autorizado (0=No, 1=Sí)',
ADD COLUMN `credit_amount` DECIMAL(15,2) DEFAULT NULL COMMENT 'Monto del crédito autorizado',
ADD COLUMN `credit_authorized_by` INT(11) DEFAULT NULL COMMENT 'ID del usuario que autorizó el crédito',
ADD COLUMN `credit_authorized_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Fecha y hora de autorización del crédito';

-- Agregar índices para mejorar el rendimiento
ALTER TABLE `clients` 
ADD KEY `idx_credit_authorized` (`credit_authorized`),
ADD KEY `idx_credit_amount` (`credit_amount`);

-- Agregar clave foránea para el usuario que autorizó el crédito
ALTER TABLE `clients` 
ADD CONSTRAINT `fk_clients_credit_authorized_by` 
FOREIGN KEY (`credit_authorized_by`) REFERENCES `users`(`id`) 
ON DELETE SET NULL ON UPDATE CASCADE;

-- Comentarios para documentar los nuevos campos
ALTER TABLE `clients` 
MODIFY COLUMN `credit_authorized` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Indica si el cliente tiene crédito autorizado (0=No, 1=Sí)',
MODIFY COLUMN `credit_amount` DECIMAL(15,2) DEFAULT NULL COMMENT 'Monto del crédito autorizado en la moneda base',
MODIFY COLUMN `credit_authorized_by` INT(11) DEFAULT NULL COMMENT 'ID del usuario administrador/supervisor que autorizó el crédito',
MODIFY COLUMN `credit_authorized_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Fecha y hora de autorización del crédito';
