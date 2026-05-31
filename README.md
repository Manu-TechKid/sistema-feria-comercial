# Sistema de Registro de Visitantes para Ferias Comerciales

Sistema completo para la gestión de visitantes, expositores, eventos y asistencia en ferias comerciales.

## Características

- **Gestión de Eventos**: Creación, edición y gestión de eventos con control de capacidad
- **Registro de Visitantes**: Registro en línea y en sitio con generación de QR
- **Check-in/Check-out**: Sistema de escaneo de códigos QR para control de asistencia
- **Gestión de Badges**: Generación e impresión de credenciales personalizadas
- **Expositores**: Gestión completa de expositores y sus stands
- **Captura de Leads**: Sistema de captura y seguimiento de leads
- **Reuniones**: Programación y gestión de citas entre visitantes y expositores
- **Reportes**: Exportación de reportes en PDF, Excel y CSV
- **Auditoría**: Registro completo de acciones en el sistema
- **Roles y Permisos**: Sistema de control de acceso basado en roles
- **Autenticación Segura**: Login, recuperación de contraseña y 2FA

## Requisitos del Sistema

- PHP 8.0 o superior
- MySQL 8.0 o superior
- Apache 2.4 o superior (con mod_rewrite habilitado)
- Extensiones PHP: PDO, PDO_MySQL, GD, mbstring, json, openssl

## Instalación

### 1. Clonar el Repositorio

```bash
git clone https://github.com/tu-repositorio/sistema-feria-comercial.git
cd sistema-feria-comercial
```

### 2. Configurar la Base de Datos

Crea una base de datos MySQL:

```sql
CREATE DATABASE sistema_feria_comercial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Importa el esquema de la base de datos:

```bash
mysql -u tu_usuario -p sistema_feria_comercial < database/schema.sql
```

### 3. Configurar la Aplicación

Edita el archivo `config/config.php` con tus credenciales:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_feria_comercial');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');
```

Configura también las opciones de email y SMS según tus necesidades.

### 4. Configurar Directorios

Asegúrate de que los siguientes directorios tengan permisos de escritura:

```bash
chmod -R 755 public/uploads
chmod -R 755 public/uploads/eventos
chmod -R 755 public/uploads/logos
chmod -R 755 public/uploads/qr-codes
chmod -R 755 public/uploads/logos-expositores
```

### 5. Configurar Servidor Web

#### Apache

Asegúrate de que `mod_rewrite` esté habilitado y que el archivo `.htaccess` esté presente en la raíz.

#### Nginx

Agrega la siguiente configuración:

```nginx
server {
    listen 80;
    server_name tu-dominio.com;
    root /ruta/al/proyecto/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 6. Usuario Administrador

El sistema incluye un usuario administrador por defecto:

- **Email**: admin@sistema.com
- **Contraseña**: Admin123!

**IMPORTANTE**: Cambia esta contraseña inmediatamente después del primer inicio de sesión.

## Estructura del Proyecto

```
sistema-feria-comercial/
├── config/              # Archivos de configuración
│   ├── config.php      # Configuración principal
│   └── database.php    # Clase de conexión a BD
├── core/               # Clases del núcleo MVC
│   ├── Controller.php  # Controlador base
│   ├── Model.php       # Modelo base
│   ├── View.php        # Clase de vistas
│   ├── Session.php     # Gestión de sesiones
│   ├── Security.php    # Funciones de seguridad
│   └── Router.php      # Enrutador
├── controllers/        # Controladores de la aplicación
├── models/            # Modelos de datos
├── views/             # Vistas de la aplicación
│   ├── layouts/       # Layouts principales
│   ├── auth/          # Vistas de autenticación
│   ├── dashboard/     # Vistas del dashboard
│   └── ...
├── includes/          # Archivos de ayuda
│   ├── functions.php  # Funciones globales
│   └── phpqrcode/     # Librería de QR
├── public/            # Archivos públicos
│   ├── assets/        # CSS, JS, imágenes
│   └── uploads/       # Archivos subidos
├── database/          # Archivos de base de datos
│   └── schema.sql     # Esquema SQL
├── .htaccess          # Configuración Apache
└── index.php          # Punto de entrada
```

## Uso

### Primer Acceso

1. Accede a `http://tu-dominio.com/login`
2. Inicia sesión con las credenciales de administrador
3. Cambia la contraseña inmediatamente
4. Configura los roles y permisos según tus necesidades

### Crear un Evento

1. Ve a la sección "Eventos" en el dashboard
2. Haz clic en "Crear Evento"
3. Completa la información del evento
4. Guarda el evento

### Registrar Visitantes

#### Registro en Sitio (Admin)

1. Ve a "Visitantes" > "Registro"
2. Completa la información del visitante
3. Selecciona el evento si aplica
4. Guarda el registro

#### Registro en Línea (Público)

1. El visitante accede a la página de registro público
2. Completa el formulario
3. Recibe un email de confirmación con su código QR

### Check-in de Visitantes

1. Ve a "QR" > "Escanear"
2. Selecciona el evento
3. Escanea el código QR del visitante
4. El sistema registra el check-in automáticamente

### Generar Badges

1. Ve a "Badges"
2. Los badges se generan automáticamente al registrar visitantes
3. Haz clic en "Imprimir" para imprimir un badge individual
4. Usa "Imprimir Lote" para imprimir múltiples badges

## Roles y Permisos

El sistema incluye los siguientes roles por defecto:

- **Administrador**: Acceso completo a todas las funciones
- **Gestor de Eventos**: Gestión de eventos y visitantes
- **Operador**: Check-in/check-out y badges
- **Expositor**: Gestión de leads y reuniones
- **Visitante**: Solo lectura de información pública

## Seguridad

- Todas las contraseñas se almacenan con hash bcrypt
- Protección CSRF en todos los formularios
- Validación de entrada para prevenir XSS
- Consultas preparadas para prevenir SQL injection
- Sesiones seguras con configuración personalizada
- Autenticación de dos factores (2FA) opcional

## Soporte

Para reportar problemas o solicitar ayuda, contacta al equipo de desarrollo.

## Licencia

Este proyecto está bajo licencia MIT.
