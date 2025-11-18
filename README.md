# Sistema de Gestión de Denuncias Municipales

Sistema web desarrollado en PHP con arquitectura MVC para la gestión de denuncias municipales.

## Características

- ✅ CRUD completo de denuncias (Crear, Leer, Actualizar, Eliminar)
- ✅ Búsqueda por título, ciudadano o ubicación
- ✅ Paginación de resultados
- ✅ Estados de denuncias: Pendiente, En proceso, Resuelto
- ✅ Diseño responsive para dispositivos móviles y escritorio
- ✅ Interfaz moderna con modales para crear/editar/eliminar

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx) o XAMPP
- Extensiones PHP: PDO, PDO_MySQL

## Instalación

1. **Clonar o copiar los archivos** al directorio de tu servidor web (por ejemplo: `htdocs` en XAMPP)

2. **Crear la base de datos:**
   - Abre phpMyAdmin o tu cliente MySQL
   - Importa el archivo `database/municipio_denuncias.sql`
   - O ejecuta manualmente el script SQL

3. **Configurar la conexión a la base de datos:**
   - Edita el archivo `config/database.php`
   - Ajusta los valores según tu configuración:
     ```php
     private $host = "localhost";
     private $db_name = "municipio_denuncias";
     private $username = "root";
     private $password = "";
     ```

4. **Acceder a la aplicación:**
   - Abre tu navegador
   - Ve a: `http://localhost/denuncias-municipio-web/`

## Estructura del Proyecto

```
denuncias-municipio-web/
├── assets/
│   ├── css/
│   │   └── style.css          # Estilos CSS
│   └── js/
│       └── main.js             # JavaScript para interactividad
├── config/
│   └── database.php            # Configuración de base de datos
├── controllers/
│   └── DenunciaController.php # Controlador principal
├── models/
│   └── Denuncia.php           # Modelo de datos
├── views/
│   └── denuncias/
│       ├── index.php          # Vista de listado
│       └── form.php           # Vista de formulario
├── database/
│   └── municipio_denuncias.sql # Script SQL
└── index.php                   # Punto de entrada (Router)
```

## Funcionalidades

### Gestión de Denuncias
- **Crear:** Click en "Nuevo" y completa el formulario
- **Editar:** Click en el ícono de lápiz (amarillo) en la tabla
- **Eliminar:** Click en el ícono de basura (rojo) y confirma
- **Buscar:** Usa el campo de búsqueda para filtrar por título, ciudadano o ubicación
- **Paginación:** Navega entre páginas usando los controles inferiores

### Campos de Denuncia
- ID (auto-generado)
- Título
- Descripción
- Ubicación
- Estado (Pendiente, En proceso, Resuelto)
- Ciudadano
- Teléfono del ciudadano
- Fecha de registro (auto-generada)

## Tecnologías Utilizadas

- **Backend:** PHP 7.4+
- **Base de Datos:** MySQL
- **Arquitectura:** MVC (Modelo-Vista-Controlador)
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Iconos:** Font Awesome 6.4.0

## Notas

- El sistema está diseñado como prototipo funcional
- La base de datos utiliza una sola tabla `denuncias`
- Las rutas están configuradas para funcionar desde la raíz del proyecto
- El diseño es responsive y se adapta a diferentes tamaños de pantalla

## Autor

Desarrollado para la Prueba de Nivel de Logro de Competencias - VIII Ciclo
Escuela Profesional de Ingeniería de Sistemas

## Licencia

Copyright © 2024 PNL Ing. Sistemas. Derechos reservados.

