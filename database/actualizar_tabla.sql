-- Script para actualizar la tabla denuncias si ya existe sin las columnas necesarias
-- Ejecutar este script si la tabla ya existe pero le faltan columnas

USE municipio_denuncias;

-- Verificar y agregar columna ciudadano si no existe
SET @col_exists = (SELECT COUNT(*) 
                   FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'municipio_denuncias' 
                   AND TABLE_NAME = 'denuncias' 
                   AND COLUMN_NAME = 'ciudadano');

SET @sql = IF(@col_exists = 0,
    'ALTER TABLE denuncias ADD COLUMN ciudadano VARCHAR(100) NOT NULL AFTER estado',
    'SELECT "La columna ciudadano ya existe" AS mensaje');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Verificar y agregar columna telefono_ciudadano si no existe
SET @col_exists = (SELECT COUNT(*) 
                   FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'municipio_denuncias' 
                   AND TABLE_NAME = 'denuncias' 
                   AND COLUMN_NAME = 'telefono_ciudadano');

SET @sql = IF(@col_exists = 0,
    'ALTER TABLE denuncias ADD COLUMN telefono_ciudadano VARCHAR(15) AFTER ciudadano',
    'SELECT "La columna telefono_ciudadano ya existe" AS mensaje');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Si prefieres una solución más simple, descomenta las siguientes líneas:
-- ALTER TABLE denuncias ADD COLUMN ciudadano VARCHAR(100) NOT NULL AFTER estado;
-- ALTER TABLE denuncias ADD COLUMN telefono_ciudadano VARCHAR(15) AFTER ciudadano;

