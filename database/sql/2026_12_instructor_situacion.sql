-- Situación del instructor (activo / inactivo). Ejecutar una sola vez, ANTES de desplegar el código.
-- Al inactivarlo también se inactiva su usuario (user.isactive = 0), que ya no puede iniciar sesión.
ALTER TABLE `instructor`
  ADD COLUMN `situacion` varchar(10) NOT NULL DEFAULT 'ACTIVO' AFTER `tarifa`;
