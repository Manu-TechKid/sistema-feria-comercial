-- ============================================
-- Sistema de Registro de Visitantes para Ferias Comerciales
-- Esquema de Base de Datos MySQL 8.x
-- ============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS sistema_feria_comercial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_feria_comercial;

-- ============================================
-- Tabla: roles
-- ============================================
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    nivel_acceso INT DEFAULT 1,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar roles por defecto
INSERT INTO roles (nombre, descripcion, nivel_acceso) VALUES
('super_admin', 'Super Administrador - Acceso total al sistema', 7),
('admin_evento', 'Administrador de Evento - Gestión de eventos', 6),
('operador_registro', 'Operador de Registro - Registro de visitantes', 5),
('supervisor', 'Supervisor - Supervisión de operaciones', 4),
('recepcionista', 'Recepcionista - Check-in/Check-out', 3),
('expositor', 'Expositor - Gestión de stand y leads', 2),
('visitante', 'Visitante - Acceso limitado', 1);

-- ============================================
-- Tabla: permisos
-- ============================================
CREATE TABLE IF NOT EXISTS permisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    modulo VARCHAR(50) NOT NULL,
    descripcion TEXT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar permisos por defecto
INSERT INTO permisos (nombre, modulo, descripcion) VALUES
('eventos.crear', 'eventos', 'Crear nuevos eventos'),
('eventos.editar', 'eventos', 'Editar eventos existentes'),
('eventos.eliminar', 'eventos', 'Eliminar eventos'),
('eventos.ver', 'eventos', 'Ver eventos'),
('visitantes.crear', 'visitantes', 'Registrar nuevos visitantes'),
('visitantes.editar', 'visitantes', 'Editar información de visitantes'),
('visitantes.eliminar', 'visitantes', 'Eliminar visitantes'),
('visitantes.ver', 'visitantes', 'Ver información de visitantes'),
('checkin.realizar', 'asistencia', 'Realizar check-in de visitantes'),
('checkout.realizar', 'asistencia', 'Realizar check-out de visitantes'),
('expositores.crear', 'expositores', 'Registrar expositores'),
('expositores.editar', 'expositores', 'Editar información de expositores'),
('leads.ver', 'leads', 'Ver leads capturados'),
('leads.exportar', 'leads', 'Exportar leads'),
('reportes.ver', 'reportes', 'Ver reportes'),
('reportes.exportar', 'reportes', 'Exportar reportes'),
('usuarios.crear', 'usuarios', 'Crear usuarios'),
('usuarios.editar', 'usuarios', 'Editar usuarios'),
('usuarios.eliminar', 'usuarios', 'Eliminar usuarios'),
('configuracion.acceder', 'configuracion', 'Acceder a configuración'),
('auditoria.ver', 'auditoria', 'Ver logs de auditoría');

-- ============================================
-- Tabla: roles_permisos (relación muchos a muchos)
-- ============================================
CREATE TABLE IF NOT EXISTS roles_permisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rol_id INT NOT NULL,
    permiso_id INT NOT NULL,
    fecha_asignacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permiso_id) REFERENCES permisos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_rol_permiso (rol_id, permiso_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: usuarios
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rol_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    foto VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    email_verificado TINYINT(1) DEFAULT 0,
    token_verificacion VARCHAR(255),
    dos_factor_habilitado TINYINT(1) DEFAULT 0,
    dos_factor_secreto VARCHAR(255),
    ultimo_acceso DATETIME,
    intentos_fallidos INT DEFAULT 0,
    bloqueado_hasta DATETIME,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: eventos
-- ============================================
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    categoria VARCHAR(100),
    ubicacion VARCHAR(255),
    direccion TEXT,
    ciudad VARCHAR(100),
    estado VARCHAR(100),
    pais VARCHAR(100) DEFAULT 'México',
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME NOT NULL,
    hora_apertura TIME,
    hora_cierre TIME,
    capacidad_maxima INT,
    capacidad_actual INT DEFAULT 0,
    imagen VARCHAR(255),
    logo VARCHAR(255),
    estado VARCHAR(20) DEFAULT 'programado',
    tipo VARCHAR(50) DEFAULT 'presencial',
    url_virtual VARCHAR(255),
    codigo VARCHAR(50) UNIQUE,
    organizador VARCHAR(200),
    contacto_organizador VARCHAR(150),
    telefono_organizador VARCHAR(20),
    requisitos TEXT,
    notas TEXT,
    creado_por INT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (creado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: visitantes
-- ============================================
CREATE TABLE IF NOT EXISTS visitantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    empresa VARCHAR(200),
    cargo VARCHAR(150),
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20),
    pais VARCHAR(100) DEFAULT 'México',
    estado VARCHAR(100),
    ciudad VARCHAR(100),
    direccion TEXT,
    codigo_postal VARCHAR(20),
    industria VARCHAR(100),
    sitio_web VARCHAR(255),
    tipo_visitante VARCHAR(50) DEFAULT 'general',
    foto VARCHAR(255),
    notas TEXT,
    intereses TEXT,
    fuente_registro VARCHAR(50) DEFAULT 'online',
    aprobado TINYINT(1) DEFAULT 1,
    fecha_nacimiento DATE,
    genero VARCHAR(20),
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_empresa (empresa),
    INDEX idx_tipo_visitante (tipo_visitante)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: registros (inscripciones a eventos)
-- ============================================
CREATE TABLE IF NOT EXISTS registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitante_id INT NOT NULL,
    evento_id INT NOT NULL,
    codigo_registro VARCHAR(50) UNIQUE NOT NULL,
    tipo_registro VARCHAR(50) DEFAULT 'online',
    estado VARCHAR(20) DEFAULT 'confirmado',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    confirmado_por INT,
    notas TEXT,
    campos_personalizados JSON,
    FOREIGN KEY (visitante_id) REFERENCES visitantes(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (confirmado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_codigo_registro (codigo_registro),
    INDEX idx_visitante_evento (visitante_id, evento_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: asistencia (check-in/check-out)
-- ============================================
CREATE TABLE IF NOT EXISTS asistencia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registro_id INT NOT NULL,
    evento_id INT NOT NULL,
    visitante_id INT NOT NULL,
    fecha_hora_entrada DATETIME,
    fecha_hora_salida DATETIME,
    metodo_entrada VARCHAR(50) DEFAULT 'qr',
    metodo_salida VARCHAR(50),
    registrado_por INT,
    reingresos INT DEFAULT 0,
    estado VARCHAR(20) DEFAULT 'dentro',
    notas TEXT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registro_id) REFERENCES registros(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (visitante_id) REFERENCES visitantes(id) ON DELETE CASCADE,
    FOREIGN KEY (registrado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_visitante_evento (visitante_id, evento_id),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: expositores
-- ============================================
CREATE TABLE IF NOT EXISTS expositores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa VARCHAR(200) NOT NULL,
    contacto_principal VARCHAR(150),
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    ciudad VARCHAR(100),
    estado VARCHAR(100),
    pais VARCHAR(100) DEFAULT 'México',
    sitio_web VARCHAR(255),
    descripcion TEXT,
    logo VARCHAR(255),
    industria VARCHAR(100),
    tamano_empresa VARCHAR(50),
    productos_servicios TEXT,
    redes_sociales JSON,
    estado VARCHAR(20) DEFAULT 'activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_empresa (empresa),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: stands
-- ============================================
CREATE TABLE IF NOT EXISTS stands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    expositor_id INT NOT NULL,
    numero_stand VARCHAR(50) NOT NULL,
    ubicacion VARCHAR(100),
    tamano VARCHAR(50),
    tipo VARCHAR(50),
    precio DECIMAL(10,2),
    estado VARCHAR(20) DEFAULT 'asignado',
    descripcion TEXT,
    fecha_asignacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (expositor_id) REFERENCES expositores(id) ON DELETE CASCADE,
    UNIQUE KEY unique_evento_stand (evento_id, numero_stand)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: reuniones
-- ============================================
CREATE TABLE IF NOT EXISTS reuniones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    visitante_id INT NOT NULL,
    expositor_id INT NOT NULL,
    fecha_hora_inicio DATETIME NOT NULL,
    fecha_hora_fin DATETIME NOT NULL,
    estado VARCHAR(20) DEFAULT 'programada',
    ubicacion VARCHAR(255),
    notas TEXT,
    creada_por INT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (visitante_id) REFERENCES visitantes(id) ON DELETE CASCADE,
    FOREIGN KEY (expositor_id) REFERENCES expositores(id) ON DELETE CASCADE,
    FOREIGN KEY (creada_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_fecha_hora (fecha_hora_inicio),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: leads
-- ============================================
CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expositor_id INT NOT NULL,
    visitante_id INT NOT NULL,
    evento_id INT NOT NULL,
    calificacion VARCHAR(50) DEFAULT 'prospecto',
    interes TEXT,
    notas TEXT,
    seguimiento_estado VARCHAR(50) DEFAULT 'pendiente',
    fecha_seguimiento DATE,
    fecha_captura DATETIME DEFAULT CURRENT_TIMESTAMP,
    capturado_por INT,
    FOREIGN KEY (expositor_id) REFERENCES expositores(id) ON DELETE CASCADE,
    FOREIGN KEY (visitante_id) REFERENCES visitantes(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (capturado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_expositor_evento (expositor_id, evento_id),
    INDEX idx_calificacion (calificacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: codigos_qr
-- ============================================
CREATE TABLE IF NOT EXISTS codigos_qr (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registro_id INT NOT NULL,
    visitante_id INT NOT NULL,
    evento_id INT NOT NULL,
    codigo_unico VARCHAR(100) UNIQUE NOT NULL,
    ruta_imagen VARCHAR(255),
    fecha_generacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_expiracion DATETIME,
    estado VARCHAR(20) DEFAULT 'activo',
    usos INT DEFAULT 0,
    FOREIGN KEY (registro_id) REFERENCES registros(id) ON DELETE CASCADE,
    FOREIGN KEY (visitante_id) REFERENCES visitantes(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    INDEX idx_codigo_unico (codigo_unico),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: badges
-- ============================================
CREATE TABLE IF NOT EXISTS badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registro_id INT NOT NULL,
    visitante_id INT NOT NULL,
    evento_id INT NOT NULL,
    tipo VARCHAR(50) DEFAULT 'visitante',
    ruta_imagen VARCHAR(255),
    impreso TINYINT(1) DEFAULT 0,
    fecha_impresion DATETIME,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registro_id) REFERENCES registros(id) ON DELETE CASCADE,
    FOREIGN KEY (visitante_id) REFERENCES visitantes(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: notificaciones
-- ============================================
CREATE TABLE IF NOT EXISTS notificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    tipo VARCHAR(50) NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    mensaje TEXT NOT NULL,
    leida TINYINT(1) DEFAULT 0,
    fecha_lectura DATETIME,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_leida (usuario_id, leida),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: documentos
-- ============================================
CREATE TABLE IF NOT EXISTS documentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entidad_tipo VARCHAR(50) NOT NULL,
    entidad_id INT NOT NULL,
    nombre_original VARCHAR(255) NOT NULL,
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta_archivo VARCHAR(255) NOT NULL,
    tipo_mime VARCHAR(100),
    tamano BIGINT,
    descripcion TEXT,
    subido_por INT,
    fecha_subida DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subido_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_entidad (entidad_tipo, entidad_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: auditoria
-- ============================================
CREATE TABLE IF NOT EXISTS auditoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    accion VARCHAR(100) NOT NULL,
    modulo VARCHAR(50),
    descripcion TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    datos_anteriores JSON,
    datos_nuevos JSON,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_usuario (usuario_id),
    INDEX idx_accion (accion),
    INDEX idx_fecha (fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: configuracion
-- ============================================
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descripcion TEXT,
    tipo VARCHAR(20) DEFAULT 'texto',
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar configuración por defecto
INSERT INTO configuracion (clave, valor, descripcion, tipo) VALUES
('nombre_sitio', 'Sistema de Registro de Visitantes', 'Nombre del sistema', 'texto'),
('email_sistema', 'noreply@sistema.com', 'Email del sistema', 'texto'),
('telefono_sistema', '', 'Teléfono de contacto', 'texto'),
('logo_sitio', '', 'Logo del sitio', 'texto'),
('habilitar_registro_online', '1', 'Habilitar registro online', 'booleano'),
('habilitar_qr', '1', 'Habilitar códigos QR', 'booleano'),
('habilitar_badges', '1', 'Habilitar impresión de badges', 'booleano'),
('habilitar_email', '1', 'Habilitar envío de emails', 'booleano'),
('habilitar_sms', '0', 'Habilitar envío de SMS', 'booleano');

-- ============================================
-- Tabla: sesiones
-- ============================================
CREATE TABLE IF NOT EXISTS sesiones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    session_id VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    fecha_inicio DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_expiracion DATETIME,
    activa TINYINT(1) DEFAULT 1,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_session_id (session_id),
    INDEX idx_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: recuperacion_password
-- ============================================
CREATE TABLE IF NOT EXISTS recuperacion_password (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    token VARCHAR(255) UNIQUE NOT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_expiracion DATETIME NOT NULL,
    utilizado TINYINT(1) DEFAULT 0,
    fecha_utilizacion DATETIME,
    ip_address VARCHAR(45),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Índices adicionales para optimización
-- ============================================
CREATE INDEX idx_eventos_fecha ON eventos(fecha_inicio, fecha_fin);
CREATE INDEX idx_eventos_estado ON eventos(estado);
CREATE INDEX idx_registros_estado ON registros(estado);
CREATE INDEX idx_registros_fecha ON registros(fecha_registro);
CREATE INDEX idx_asistencia_fecha ON asistencia(fecha_hora_entrada);
CREATE INDEX idx_notificaciones_fecha ON notificaciones(fecha_creacion);
