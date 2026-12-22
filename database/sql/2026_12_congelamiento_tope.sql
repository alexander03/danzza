-- Tope de días del congelamiento (opcional): al descongelar se suman como máximo esos días al vencimiento.
-- NULL = sin tope. Ejecutar una sola vez, ANTES de desplegar el código.
ALTER TABLE `congelamiento`
  ADD COLUMN `tope` int DEFAULT NULL AFTER `dias`;
