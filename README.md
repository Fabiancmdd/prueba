# Sistema de Control y Seguimiento de Participación

Sistema web para administrar y monitorear la participación y asistencia de personas relacionadas a procesos electorales o campañas.

## Características

- **Tabla principal de usuarios** con nombre, porcentaje de participación y tipos (presencial, monetario, en especie)
- **Control de asistencia** por turnos (mañana, tarde, noche) con fechas
- **Búsqueda avanzada** por nombre, carnet, teléfono, email, recinto y mesa de votación
- **Dashboard** con estadísticas y gráficos interactivos
- **Diseño responsive** adaptable a celulares y computadoras
- **Panel administrativo** con CRUD completo de usuarios

## Tecnologías

- PHP 8.x
- MySQL 8.x
- HTML5 / CSS3
- JavaScript (ES6+)
- Bootstrap 5.3
- Chart.js
- SweetAlert2

## Instalación

1. Clonar el repositorio
2. Crear la base de datos ejecutando `sql/schema.sql`
3. Configurar las credenciales en `config/database.php`
4. Configurar Apache para apuntar al directorio del proyecto
5. Acceder desde el navegador

## Estructura del Proyecto

```
├── api/                  # Endpoints de la API REST
│   ├── attendance.php    # CRUD de asistencias
│   ├── participation.php # Actualización de participación
│   ├── stats.php         # Estadísticas del dashboard
│   └── users.php         # CRUD de usuarios
├── assets/
│   ├── css/styles.css    # Estilos principales
│   └── js/               # JavaScript por módulo
├── config/
│   └── database.php      # Configuración de BD
├── includes/
│   ├── header.php        # Header común
│   └── footer.php        # Footer común
├── sql/
│   └── schema.sql        # Esquema de la base de datos
├── index.php             # Dashboard
├── usuarios.php          # Gestión de usuarios
├── asistencia.php        # Control de asistencia
└── busqueda.php          # Búsqueda avanzada
```
