-- Agregar campo user_id a la tabla clients para asociar cada cliente con su vendedor
-- Ejecutar este script para actualizar la base de datos existente

USE `cotizador`;

-- Agregar columna user_id a la tabla clients
ALTER TABLE `clients` 
ADD COLUMN `user_id` int(11) DEFAULT NULL AFTER `id`,
ADD INDEX `idx_user_id` (`user_id`),
ADD CONSTRAINT `fk_clients_user_id` 
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) 
    ON DELETE SET NULL ON UPDATE CASCADE;

-- Agregar restricción de email único
ALTER TABLE `clients` 
ADD UNIQUE INDEX `idx_email_unique` (`email`);

-- Asignar todos los clientes existentes al primer usuario admin (ajustar según sea necesario)
-- Esto es temporal para migrar datos existentes
UPDATE `clients` SET `user_id` = 1 WHERE `user_id` IS NULL;
