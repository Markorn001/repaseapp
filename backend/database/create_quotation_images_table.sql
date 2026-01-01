-- Tabla para almacenar imágenes de cotizaciones
CREATE TABLE `quotation_images` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `quotation_id` INT(11) NOT NULL,
  `image_name` VARCHAR(255) NOT NULL,
  `image_path` VARCHAR(500) NOT NULL,
  `image_size` INT(11) DEFAULT NULL,
  `image_type` VARCHAR(100) DEFAULT NULL,
  `upload_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `created_by` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_quotation_images_quotation` (`quotation_id`),
  KEY `fk_quotation_images_user` (`created_by`),
  CONSTRAINT `fk_quotation_images_quotation` 
    FOREIGN KEY (`quotation_id`) 
    REFERENCES `quotations` (`id`) 
    ON DELETE CASCADE 
    ON UPDATE CASCADE,
  CONSTRAINT `fk_quotation_images_user` 
    FOREIGN KEY (`created_by`) 
    REFERENCES `users` (`id`) 
    ON DELETE SET NULL 
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
