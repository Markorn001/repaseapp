-- Agregar columna quotation_counter a la tabla users
-- Este contador almacenará el último número de cotización asignado a cada usuario

USE `cotizador`;

-- Verificar si la columna ya existe antes de agregarla
SET @column_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'cotizador' 
    AND TABLE_NAME = 'users' 
    AND COLUMN_NAME = 'quotation_counter'
);

-- Solo agregar la columna si no existe
SET @sql = IF(@column_exists = 0, 
    'ALTER TABLE `users` ADD COLUMN `quotation_counter` int(11) NOT NULL DEFAULT 0 AFTER `phone`', 
    'SELECT "La columna quotation_counter ya existe" as message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Inicializar el contador basado en las cotizaciones existentes
-- Para cada usuario, contar cuántas cotizaciones ha creado y establecer el contador
UPDATE `users` u 
SET `quotation_counter` = (
    SELECT COALESCE(COUNT(*), 0) 
    FROM `quotations` q 
    WHERE q.created_by = u.id
);

-- Verificar que la migración fue exitosa
SELECT 
    u.id,
    u.username,
    u.full_name,
    u.quotation_counter,
    COUNT(q.id) as actual_quotations
FROM `users` u
LEFT JOIN `quotations` q ON q.created_by = u.id
GROUP BY u.id, u.username, u.full_name, u.quotation_counter
ORDER BY u.id;

-- Comentario: La columna quotation_counter se incrementará automáticamente
-- cada vez que un usuario cree una nueva cotización
