-- Agregar campos faltantes a la tabla suppliers existente
ALTER TABLE `suppliers`
    ADD COLUMN `email_1` varchar(100) DEFAULT NULL COMMENT 'Email principal' AFTER `contact_name`,
    ADD COLUMN `email_2` varchar(100) DEFAULT NULL COMMENT 'Email secundario' AFTER `email_1`,
    ADD COLUMN `email_3` varchar(100) DEFAULT NULL COMMENT 'Email adicional' AFTER `email_2`,
    ADD COLUMN `website` varchar(255) DEFAULT NULL COMMENT 'Página web' AFTER `fax`,
    ADD COLUMN `rfc` varchar(20) DEFAULT NULL COMMENT 'RFC (para México)' AFTER `website`,
    ADD COLUMN `brands` text DEFAULT NULL COMMENT 'Marcas que maneja (separadas por comas)' AFTER `rfc`;

-- Migrar datos existentes del campo email a email_1
UPDATE `suppliers` SET `email_1` = `email` WHERE `email` IS NOT NULL AND `email_1` IS NULL;

-- Agregar índices
ALTER TABLE `suppliers`
    ADD KEY `idx_rfc` (`rfc`);
