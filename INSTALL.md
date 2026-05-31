# Guía de Instalación Detallada

Esta guía proporciona instrucciones paso a paso para instalar el Sistema de Registro de Visitantes.

## Requisitos Previos

Antes de comenzar, asegúrate de tener:

- Un servidor web (Apache 2.4+ o Nginx)
- PHP 8.0 o superior
- MySQL 8.0 o superior
- Acceso a línea de comandos del servidor
- Un editor de texto o IDE

## Paso 1: Descargar el Sistema

### Opción A: Git Clone

```bash
git clone https://github.com/tu-repositorio/sistema-feria-comercial.git
cd sistema-feria-comercial
```

### Opción B: Descarga Manual

1. Descarga el archivo ZIP del repositorio
2. Extrae el contenido en tu directorio web
3. Renombra el directorio a `sistema-feria-comercial`

## Paso 2: Configurar la Base de Datos

### 2.1 Crear la Base de Datos

Accede a MySQL y ejecuta:

```sql
CREATE DATABASE sistema_feria_comercial 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

### 2.2 Crear Usuario de Base de Datos (Opcional pero Recomendado)

```sql
CREATE USER 'sistema_user'@'localhost' IDENTIFIED BY 'tu_contraseña_segura';
GRANT ALL PRIVILEGES ON sistema_feria_comercial.* TO 'sistema_user'@'localhost';
FLUSH PRIVILEGES;
```

### 2.3 Importar el Esquema

```bash
mysql -u sistema_user -p sistema_feria_comercial < database/schema.sql
```

O usando phpMyAdmin:
1. Abre phpMyAdmin
2. Selecciona la base de datos `sistema_feria_comercial`
3. Haz clic en "Importar"
4. Selecciona el archivo `database/schema.sql`
5. Haz clic en "Ejecutar"

## Paso 3: Configurar la Aplicación

### 3.1 Editar config.php

Abre `config/config.php` y modifica las siguientes secciones:

#### Configuración de Base de Datos

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_feria_comercial');
define('DB_USER', 'sistema_user');
define('DB_PASS', 'tu_contraseña_segura');
```

#### Configuración del Sitio

```php
define('SITE_NAME', 'Tu Nombre de Sitio');
define('SITE_URL', 'http://tu-dominio.com');
define('SITE_EMAIL', 'noreply@tu-dominio.com');
```

#### Configuración de Email (SMTP)

```php
define('SMTP_HOST', 'smtp.tu-proveedor.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_email@tu-dominio.com');
define('SMTP_PASS', 'tu_contraseña_email');
define('SMTP_ENCRYPTION', 'tls');
```

#### Configuración de SMS (Opcional)

```php
define('SMS_API_KEY', 'tu_api_key');
define('SMS_API_SECRET', 'tu_api_secret');
define('SMS_FROM', 'tu_numero');
```

### 3.2 Configurar Directorios de Upload

Asegúrate de que los directorios existan y tengan permisos de escritura:

```bash
mkdir -p public/uploads/eventos
mkdir -p public/uploads/logos
mkdir -p public/uploads/qr-codes
mkdir -p public/uploads/logos-expositores
chmod -R 755 public/uploads
```

## Paso 4: Configurar el Servidor Web

### Apache

#### 4.1 Habilitar mod_rewrite

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### 4.2 Configurar Virtual Host

Crea un archivo de configuración:

```apache
<VirtualHost *:80>
    ServerName tu-dominio.com
    DocumentRoot /ruta/al/proyecto/public

    <Directory /ruta/al/proyecto/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/sistema-error.log
    CustomLog ${APACHE_LOG_DIR}/sistema-access.log combined
</VirtualHost>
```

Habilita el sitio:

```bash
sudo a2ensite sistema-feria
sudo systemctl reload apache2
```

### Nginx

Crea un archivo de configuración:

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

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Recarga Nginx:

```bash
sudo nginx -t
sudo systemctl reload nginx
```

## Paso 5: Configurar HTTPS (Recomendado)

### Usando Certbot (Let's Encrypt)

```bash
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d tu-dominio.com
```

## Paso 6: Primer Acceso

1. Abre tu navegador y accede a `http://tu-dominio.com/login`
2. Inicia sesión con:
   - Email: `admin@sistema.com`
   - Contraseña: `Admin123!`
3. Cambia la contraseña inmediatamente
4. Configura los roles y permisos según tus necesidades

## Paso 7: Configuración Inicial

### 7.1 Crear Roles Adicionales

1. Ve a "Usuarios" > "Roles"
2. Crea los roles necesarios para tu organización
3. Asigna los permisos correspondientes

### 7.2 Crear Usuarios

1. Ve a "Usuarios" > "Crear Usuario"
2. Crea usuarios para cada rol
3. Asigna los roles correspondientes

### 7.3 Configurar el Primer Evento

1. Ve a "Eventos" > "Crear Evento"
2. Completa la información del evento
3. Guarda el evento

## Solución de Problemas

### Error de Conexión a Base de Datos

- Verifica que MySQL esté ejecutándose
- Verifica las credenciales en `config/config.php`
- Asegúrate de que la base de datos exista

### Error de Permisos

- Verifica que los directorios de upload tengan permisos de escritura
- Asegúrate de que el usuario del servidor web tenga acceso

### URLs no funcionan

- Verifica que mod_rewrite esté habilitado (Apache)
- Verifica la configuración del servidor web
- Revisa el archivo `.htaccess`

### Emails no se envían

- Verifica la configuración SMTP
- Asegúrate de que el puerto SMTP esté abierto
- Verifica las credenciales de email

## Actualización del Sistema

### Actualizar desde Git

```bash
cd sistema-feria-comercial
git pull origin main
```

### Actualizar Base de Datos

Si hay cambios en el esquema:

```bash
mysql -u sistema_user -p sistema_feria_comercial < database/updates/update_v1.1.sql
```

## Respaldo y Restauración

### Respaldo de Base de Datos

```bash
mysqldump -u sistema_user -p sistema_feria_comercial > backup_$(date +%Y%m%d).sql
```

### Restaurar Base de Datos

```bash
mysql -u sistema_user -p sistema_feria_comercial < backup_20240101.sql
```

### Respaldo de Archivos

```bash
tar -czf backup_files_$(date +%Y%m%d).tar.gz public/uploads
```

## Soporte

Para asistencia adicional, consulta:
- La documentación en `docs/`
- Los issues en GitHub
- Contacta al equipo de desarrollo
