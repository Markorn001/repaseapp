-- Agregar columnas order_number y order_type a la tabla quotations
-- order_number: Número de orden generado (OP-0001, OC-0001, etc.)
-- order_type: Tipo de orden (international o national)
-- order_supplier_id: Proveedor general de la orden
-- order_payment_method: Método de pago general de la orden
-- order_currency: Moneda general de la orden
-- order_apply_iva: Si aplica IVA general de la orden

ALTER TABLE `quotations` 
ADD COLUMN `order_number` VARCHAR(20) NULL DEFAULT NULL AFTER `quotation_number`,
ADD COLUMN `order_type` VARCHAR(20) NULL DEFAULT NULL AFTER `order_number`,
ADD COLUMN `order_supplier_id` INT(11) NULL DEFAULT NULL AFTER `order_type`,
ADD COLUMN `order_payment_method` VARCHAR(100) NULL DEFAULT NULL AFTER `order_supplier_id`,
ADD COLUMN `order_currency` VARCHAR(10) NULL DEFAULT 'MXN' AFTER `order_payment_method`,
ADD COLUMN `order_apply_iva` TINYINT(1) NOT NULL DEFAULT 0 AFTER `order_currency`;

-- Agregar índice para búsquedas rápidas por número de orden
CREATE INDEX `idx_order_number` ON `quotations` (`order_number`);

-- Agregar foreign key para el proveedor
ALTER TABLE `quotations` 
ADD CONSTRAINT `fk_quotations_order_supplier` 
FOREIGN KEY (`order_supplier_id`) REFERENCES `suppliers` (`id`) 
ON DELETE SET NULL ON UPDATE CASCADE;

