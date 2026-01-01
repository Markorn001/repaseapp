-- Script para agregar la columna phone a la tabla users si no existe
USE `cotizador`;

-- Verificar si la columna phone existe, si no existe la agregamos
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists 
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = 'cotizador' 
AND TABLE_NAME = 'users' 
AND COLUMN_NAME = 'phone';

-- Solo agregar la columna si no existe
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `users` ADD COLUMN `phone` varchar(20) NULL DEFAULT NULL AFTER `full_name`',
    'SELECT "La columna phone ya existe" as message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Comentario: La columna phone es opcional y puede contener números de teléfono
-- con formato: +52 55 1234 5678 o 55-1234-5678
