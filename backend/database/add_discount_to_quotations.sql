-- Agregar columna discount_rate y discount_amount a la tabla quotations
-- Este campo permitirá aplicar descuentos porcentuales a las cotizaciones

USE `cotizador`;

-- Verificar si las columnas ya existen antes de agregarlas
SET @discount_rate_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'cotizador' 
    AND TABLE_NAME = 'quotations' 
    AND COLUMN_NAME = 'discount_rate'
);

SET @discount_amount_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'cotizador' 
    AND TABLE_NAME = 'quotations' 
    AND COLUMN_NAME = 'discount_amount'
);

-- Solo agregar las columnas si no existen
SET @sql_discount_rate = IF(@discount_rate_exists = 0, 
    'ALTER TABLE `quotations` ADD COLUMN `discount_rate` decimal(5,2) DEFAULT 0.00 AFTER `tax_rate`', 
    'SELECT "La columna discount_rate ya existe" as message'
);

SET @sql_discount_amount = IF(@discount_amount_exists = 0, 
    'ALTER TABLE `quotations` ADD COLUMN `discount_amount` decimal(15,2) DEFAULT 0.00 AFTER `discount_rate`', 
    'SELECT "La columna discount_amount ya existe" as message'
);

PREPARE stmt1 FROM @sql_discount_rate;
EXECUTE stmt1;
DEALLOCATE PREPARE stmt1;

PREPARE stmt2 FROM @sql_discount_amount;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

-- Verificar que la migración fue exitosa
SELECT 
    COLUMN_NAME,
    DATA_TYPE,
    IS_NULLABLE,
    COLUMN_DEFAULT,
    COLUMN_COMMENT
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'cotizador' 
AND TABLE_NAME = 'quotations' 
AND COLUMN_NAME IN ('discount_rate', 'discount_amount')
ORDER BY ORDINAL_POSITION;

-- Comentario: Las columnas discount_rate y discount_amount se usarán para:
-- discount_rate: Porcentaje de descuento (ej: 10.00 para 10%)
-- discount_amount: Monto del descuento calculado automáticamente
