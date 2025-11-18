-- Script simple para agregar las columnas faltantes a la tabla denuncias
-- Ejecuta este script en phpMyAdmin o MySQL

USE municipio_denuncias;

-- Agregar columna ciudadano si no existe
ALTER TABLE denuncias 
ADD COLUMN IF NOT EXISTS ciudadano VARCHAR(100) NOT NULL DEFAULT '' AFTER estado;

-- Agregar columna telefono_ciudadano si no existe  
ALTER TABLE denuncias 
ADD COLUMN IF NOT EXISTS telefono_ciudadano VARCHAR(15) AFTER ciudadano;

-- Si la sintaxis IF NOT EXISTS no funciona en tu versión de MySQL, usa esto:
-- ALTER TABLE denuncias ADD COLUMN ciudadano VARCHAR(100) NOT NULL DEFAULT '' AFTER estado;
-- ALTER TABLE denuncias ADD COLUMN telefono_ciudadano VARCHAR(15) AFTER ciudadano;

