-- Pago al instructor por cada clase (horario + fecha) desde Validar horario. Ejecutar una sola vez, ANTES de desplegar el código.
-- Solo se paga una clase con ADMIN CONFIRMADO. Anular un pago lo marca con deleted_at (queda el registro).

CREATE TABLE `pagoinstructor` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `horario_id` int NOT NULL,
  `fecha` date NOT NULL COMMENT 'Fecha de la clase',
  `instructor_id` int NOT NULL COMMENT 'Instructor que dictó la clase ese día (puede ser un reemplazo)',
  `monto` decimal(18,2) NOT NULL,
  `fechapago` date NOT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `usuario_id` int UNSIGNED DEFAULT NULL COMMENT 'Administrador que registró el pago',
  `usuarioanula_id` int UNSIGNED DEFAULT NULL COMMENT 'Administrador que anuló el pago',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pagoinstructor_horario_fecha_index` (`horario_id`, `fecha`),
  KEY `pagoinstructor_instructor_id_index` (`instructor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;
