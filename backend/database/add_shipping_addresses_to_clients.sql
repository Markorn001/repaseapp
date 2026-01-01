-- Agregar dos direcciones de envío y selector de preferida a la tabla clients
USE `cotizador`;

ALTER TABLE `clients`
  ADD COLUMN `shipping_address_1` TEXT NULL AFTER `observaciones`,
  ADD COLUMN `shipping_address_2` TEXT NULL AFTER `shipping_address_1`,
  ADD COLUMN `preferred_shipping_address` TINYINT(1) NULL DEFAULT NULL COMMENT '1 = address_1, 2 = address_2' AFTER `shipping_address_2`;

-- Índices opcionales si se filtra por preferida
ALTER TABLE `clients`
  ADD KEY `idx_preferred_shipping_address` (`preferred_shipping_address`);
