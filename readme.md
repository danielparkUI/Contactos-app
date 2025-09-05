# 📱 Gestor de Contactos - Aplicación PHP Moderna

Una aplicación web completa para la gestión de contactos personales, desarrollada con PHP puro siguiendo el patrón MVC y mejores prácticas de desarrollo.

## Características Principales

### Funcionalidades Completas
- **CRUD completo** de contactos
- **Búsqueda en tiempo real** por nombre, email o teléfono
- **Estadísticas del usuario** (total, con email, con teléfono)
- **Exportación múltiple** (CSV, JSON, VCard)
- **Enlaces directos** para llamar y enviar emails
- **Panel de administración** con estado del sistema

### Experiencia de Usuario
- **Auto-búsqueda** mientras escribes
- **Validación en tiempo real** de formularios
- **Confirmaciones inteligentes** antes de eliminar
- **Estados vacíos informativos**
- **Mensajes de feedback** claros

### Requisitos Previos
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx) o PHP built-in server
- Composer (opcional, para autoloading avanzado)

### Paso: Configura la Conexión
Edita el archivo `config/Database.php` con tus credenciales:
```php
private $host = "localhost";
private $db_name = "contacts_app";
private $username = "tu_usuario";
private $password = "tu_contraseña";
```

## Estructura del Proyecto

```
contact-app/
├── config/
│   └── Database.php          # Configuración de base de datos
├── controllers/
│   ├── AuthController.php    # Controlador de autenticación
│   └── ContactController.php # Controlador de contactos
├── models/
│   ├── User.php             # Modelo de usuarios
│   └── Contact.php          # Modelo de contactos
├── views/
│   ├── layout.php           # Layout base
│   ├── auth/
│   │   ├── login.php        # Página de login
│   │   └── register.php     # Página de registro
│   └── contacts/
│       ├── index.php        # Lista de contactos
│       ├── create.php       # Crear contacto
│       ├── edit.php         # Editar contacto
│       └── delete.php       # Eliminar contacto
├── public/
│   ├── index.php            # Punto de entrada
│   ├── style.css            # Estilos CSS
│   └── .htaccess            # Configuración Apache
├── admin/
│   └── status.php           # Panel de administración
├── logs/                 # Logs del sistema
├── vendor/               # Dependencias Composer
└── README.md                # Este archivo