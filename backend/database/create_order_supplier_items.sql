-- Crear tabla para almacenar costos de proveedor por item de orden
-- El proveedor es general de la orden, solo el costo se almacena por item
CREATE TABLE IF NOT EXISTS `order_supplier_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_id` int(11) NOT NULL COMMENT 'ID de la cotización (orden de compra)',
  `quotation_item_id` int(11) NOT NULL COMMENT 'ID del item de la cotización',
  `supplier_cost` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Costo del proveedor para esta pieza',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quotation_id` (`quotation_id`),
  KEY `idx_quotation_item_id` (`quotation_item_id`),
  CONSTRAINT `fk_order_supplier_items_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_supplier_items_item` FOREIGN KEY (`quotation_item_id`) REFERENCES `quotation_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Costos de proveedor por item de órdenes de compra';

