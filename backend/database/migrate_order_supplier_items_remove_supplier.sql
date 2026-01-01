-- Script de migración para eliminar supplier_id de order_supplier_items
-- Este script debe ejecutarse si la tabla ya existe con la columna supplier_id

-- Primero, encontrar el nombre exacto de la restricción de clave foránea
-- MySQL no soporta DROP FOREIGN KEY IF EXISTS, así que debemos hacerlo manualmente
-- Si la tabla tiene la columna supplier_id, primero eliminamos la restricción

-- Paso 1: Eliminar la restricción de clave foránea (ajusta el nombre si es diferente)
SET @constraint_name = (
    SELECT CONSTRAINT_NAME 
    FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_supplier_items' 
    AND COLUMN_NAME = 'supplier_id' 
    AND REFERENCED_TABLE_NAME IS NOT NULL
    LIMIT 1
);

SET @sql = IF(@constraint_name IS NOT NULL, 
    CONCAT('ALTER TABLE `order_supplier_items` DROP FOREIGN KEY `', @constraint_name, '`'), 
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Paso 2: Eliminar el índice si existe
SET @index_name = (
    SELECT INDEX_NAME 
    FROM information_schema.STATISTICS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_supplier_items' 
    AND COLUMN_NAME = 'supplier_id'
    AND INDEX_NAME != 'PRIMARY'
    LIMIT 1
);

SET @sql = IF(@index_name IS NOT NULL, 
    CONCAT('ALTER TABLE `order_supplier_items` DROP INDEX `', @index_name, '`'), 
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Paso 3: Eliminar la columna supplier_id si existe
SET @column_exists = (
    SELECT COUNT(*) 
    FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_supplier_items' 
    AND COLUMN_NAME = 'supplier_id'
);

SET @sql = IF(@column_exists > 0, 
    'ALTER TABLE `order_supplier_items` DROP COLUMN `supplier_id`', 
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

