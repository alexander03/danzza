-- Tipo de usuario RECEPCION con acceso a Reserva, Clientes, Asistencia Instructor y Horarios.
-- Ejecutar una sola vez. Luego el administrador crea los usuarios de recepción en "Usuario".
-- A diferencia del administrador, recepción no puede reservar una clase restringida por el plan del cliente.
INSERT INTO `usertype` (`name`, `created_at`, `updated_at`)
SELECT 'RECEPCION', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `usertype` WHERE `name` = 'RECEPCION' AND `deleted_at` IS NULL);

-- 31 Horarios, 32 Reserva, 34 Clientes, 37 Asistencia Instructor
INSERT INTO `permission` (`usertype_id`, `menuoption_id`, `created_at`, `updated_at`)
SELECT t.`id`, m.`id`, NOW(), NOW()
FROM `usertype` t
JOIN `menuoption` m ON m.`id` IN (31, 32, 34, 37) AND m.`deleted_at` IS NULL
WHERE t.`name` = 'RECEPCION' AND t.`deleted_at` IS NULL
  AND NOT EXISTS (SELECT 1 FROM `permission` p WHERE p.`usertype_id` = t.`id` AND p.`menuoption_id` = m.`id`);
