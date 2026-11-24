-- =====================================================
-- SOLO DESARROLLO LOCAL
-- Pone la base local (restaurada de cotizador2.sql, ene-2026) al día con
-- las columnas/tablas que ya existen en producción y que el código usa.
-- NO ejecutar en producción.
-- =====================================================

ALTER TABLE clients ADD COLUMN rfc VARCHAR(20) NULL AFTER empresa;

ALTER TABLE quotations
  ADD COLUMN show_brand TINYINT(1) NOT NULL DEFAULT 1 AFTER brand,
  ADD COLUMN equipment_data TEXT NULL AFTER show_brand,
  ADD COLUMN sold_to_company VARCHAR(255) NULL AFTER order_delivery_date;

ALTER TABLE exit_passes
  ADD COLUMN shipping_method VARCHAR(100) NULL AFTER delivery_address,
  ADD COLUMN shipping_type VARCHAR(100) NULL AFTER shipping_method,
  ADD COLUMN internal_reference VARCHAR(255) NULL AFTER notes,
  ADD COLUMN return_reason TEXT NULL AFTER internal_reference,
  MODIFY COLUMN status ENUM('pending','in_transit','delivered','cancelled','returned') DEFAULT 'pending';

ALTER TABLE order_supplier_items ADD COLUMN delivery_time VARCHAR(100) NULL AFTER supplier_cost;

CREATE TABLE IF NOT EXISTS company_documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  doc_key VARCHAR(50) NOT NULL UNIQUE,
  title VARCHAR(150) NULL,
  file_name VARCHAR(255) NULL,
  file_path VARCHAR(255) NULL,
  mime VARCHAR(100) NULL,
  status VARCHAR(20) NULL,
  uploaded_by INT NULL,
  uploaded_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS other_documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  file_name VARCHAR(255) NULL,
  file_path VARCHAR(255) NULL,
  mime VARCHAR(100) NULL,
  uploaded_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
