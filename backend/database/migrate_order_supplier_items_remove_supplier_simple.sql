-- Script de migración SIMPLE para eliminar supplier_id de order_supplier_items
-- Ejecuta estos comandos uno por uno si el script dinámico no funciona

-- 1. Eliminar la restricción de clave foránea (ajusta el nombre si es diferente)
-- Primero verifica el nombre exacto con:
-- SHOW CREATE TABLE order_supplier_items;

ALTER TABLE `order_supplier_items` 
DROP FOREIGN KEY `fk_order_supplier_items_supplier`;

-- 2. Eliminar el índice si existe
ALTER TABLE `order_supplier_items` 
DROP INDEX `idx_supplier_id`;

-- 3. Eliminar la columna supplier_id
ALTER TABLE `order_supplier_items` 
DROP COLUMN `supplier_id`;



