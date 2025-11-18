<?php
// Script para verificar y crear/actualizar la tabla denuncias
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if($conn) {
    echo "✓ Conexión a la base de datos exitosa\n\n";
    
    // Verificar si la tabla existe
    $stmt = $conn->query("SHOW TABLES LIKE 'denuncias'");
    $tableExists = $stmt->rowCount() > 0;
    
    if($tableExists) {
        echo "✓ La tabla 'denuncias' existe\n\n";
        
        // Mostrar estructura actual
        echo "Estructura actual de la tabla:\n";
        $stmt = $conn->query("DESCRIBE denuncias");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($columns as $column) {
            echo "  - {$column['Field']} ({$column['Type']})\n";
        }
        
        // Verificar si falta la columna ciudadano
        $hasCiudadano = false;
        foreach($columns as $column) {
            if($column['Field'] === 'ciudadano') {
                $hasCiudadano = true;
                break;
            }
        }
        
        if(!$hasCiudadano) {
            echo "\n⚠ La columna 'ciudadano' no existe. Intentando agregarla...\n";
            try {
                $conn->exec("ALTER TABLE denuncias ADD COLUMN ciudadano VARCHAR(100) NOT NULL AFTER estado");
                echo "✓ Columna 'ciudadano' agregada exitosamente\n";
            } catch(PDOException $e) {
                echo "✗ Error al agregar columna: " . $e->getMessage() . "\n";
            }
        }
        
        // Verificar si falta la columna telefono_ciudadano
        $hasTelefono = false;
        foreach($columns as $column) {
            if($column['Field'] === 'telefono_ciudadano') {
                $hasTelefono = true;
                break;
            }
        }
        
        if(!$hasTelefono) {
            echo "\n⚠ La columna 'telefono_ciudadano' no existe. Intentando agregarla...\n";
            try {
                $conn->exec("ALTER TABLE denuncias ADD COLUMN telefono_ciudadano VARCHAR(15) AFTER ciudadano");
                echo "✓ Columna 'telefono_ciudadano' agregada exitosamente\n";
            } catch(PDOException $e) {
                echo "✗ Error al agregar columna: " . $e->getMessage() . "\n";
            }
        }
        
    } else {
        echo "✗ La tabla 'denuncias' NO existe. Creándola...\n\n";
        
        // Crear la tabla
        $sql = "CREATE TABLE IF NOT EXISTS denuncias (
            id INT PRIMARY KEY AUTO_INCREMENT,
            titulo VARCHAR(100) NOT NULL,
            descripcion VARCHAR(255) NOT NULL,
            ubicacion VARCHAR(150) NOT NULL,
            estado VARCHAR(20) NOT NULL,
            ciudadano VARCHAR(100) NOT NULL,
            telefono_ciudadano VARCHAR(15),
            fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_estado (estado),
            INDEX idx_ciudadano (ciudadano),
            INDEX idx_fecha (fecha_registro)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $conn->exec($sql);
            echo "✓ Tabla 'denuncias' creada exitosamente\n";
        } catch(PDOException $e) {
            echo "✗ Error al crear tabla: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n✓ Verificación completada\n";
    
} else {
    echo "✗ Error: No se pudo conectar a la base de datos\n";
}
?>

