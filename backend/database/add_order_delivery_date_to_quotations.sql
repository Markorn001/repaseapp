-- Agregar columna order_delivery_date a la tabla quotations
-- order_delivery_date: Fecha de entrega de la solicitud de compra

ALTER TABLE `quotations` 
ADD COLUMN `order_delivery_date` DATE NULL DEFAULT NULL AFTER `order_apply_iva`;



