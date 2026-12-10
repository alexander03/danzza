-- Varias clases con límite por plan (cada una con sus créditos, máximo y periodo).
-- Ejecutar una sola vez, ANTES de desplegar el código.

CREATE TABLE `planlimite` (
  `id` int NOT NULL AUTO_INCREMENT,
  `plan_id` int NOT NULL,
  `clase_id` int NOT NULL,
  `creditos` int DEFAULT NULL COMMENT 'Créditos que consume esa clase; NULL = 1',
  `limite` int DEFAULT NULL COMMENT 'Máximo de esa clase por periodo; NULL = sin máximo',
  `periodo` varchar(10) DEFAULT NULL COMMENT 'MES = mes calendario, 30DIAS = cada 30 días desde el inicio del plan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `planlimite_plan_clase` (`plan_id`, `clase_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Copia la clase con límite que ya tenía cada plan
INSERT INTO `planlimite` (`plan_id`, `clase_id`, `creditos`, `limite`, `periodo`, `created_at`, `updated_at`)
SELECT `id`, `claselimite_id`, `creditosclaselimite`, `limiteclases`, `periodolimite`, NOW(), NOW()
FROM `plan`
WHERE `claselimite_id` IS NOT NULL;

-- Las columnas claselimite_id, creditosclaselimite, limiteclases y periodolimite de `plan` ya no se usan
-- (se dejan por si hay que volver atrás).
