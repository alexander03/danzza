-- Instructor reemplazo de un horario en una fecha (Validar horario). Ejecutar una sola vez, ANTES de desplegar el código.
-- Si existe, ese día el horario lo dicta este instructor en lugar del instructor del horario.

CREATE TABLE `horarioreemplazo` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `horario_id` int NOT NULL,
  `fecha` date NOT NULL,
  `instructor_id` int NOT NULL,
  `usuario_id` int UNSIGNED DEFAULT NULL COMMENT 'Administrador que hizo el cambio',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `horarioreemplazo_horario_fecha_unique` (`horario_id`, `fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;
