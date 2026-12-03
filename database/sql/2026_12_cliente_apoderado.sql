-- Nombre del apoderado del cliente (el DNI ya existe en dniapoderado). Ejecutar una sola vez, ANTES de desplegar el código.
ALTER TABLE `cliente`
  ADD COLUMN `nombreapoderado` varchar(200) DEFAULT NULL AFTER `dniapoderado`;
