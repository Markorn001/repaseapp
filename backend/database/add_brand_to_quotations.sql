-- Agregar campo marca a la tabla de cotizaciones
-- Este script agrega el campo 'brand' (marca) a la tabla quotations

USE `cotizador`;

-- Verificar si la columna ya existe antes de agregarla
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists 
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = 'cotizador' 
AND TABLE_NAME = 'quotations' 
AND COLUMN_NAME = 'brand';

-- Agregar la columna solo si no existe
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `quotations` ADD COLUMN `brand` varchar(100) DEFAULT NULL AFTER `delivery_location`',
    'SELECT "La columna brand ya existe en la tabla quotations" as message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Agregar índice para mejorar el rendimiento de búsquedas por marca
SET @index_exists = 0;
SELECT COUNT(*) INTO @index_exists 
FROM information_schema.STATISTICS 
WHERE TABLE_SCHEMA = 'cotizador' 
AND TABLE_NAME = 'quotations' 
AND INDEX_NAME = 'idx_brand';

SET @sql_index = IF(@index_exists = 0, 
    'ALTER TABLE `quotations` ADD INDEX `idx_brand` (`brand`)',
    'SELECT "El índice idx_brand ya existe en la tabla quotations" as message'
);

PREPARE stmt_index FROM @sql_index;
EXECUTE stmt_index;
DEALLOCATE PREPARE stmt_index;

-- Mostrar mensaje de confirmación
SELECT 'Campo brand agregado exitosamente a la tabla quotations' as result;
