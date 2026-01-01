-- Agrega la columna para notas internas a la tabla quotations
ALTER TABLE `quotations`
ADD COLUMN `internal_notes` TEXT NULL AFTER `notes`;


