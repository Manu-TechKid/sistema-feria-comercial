-- Datos de Demostración
-- Sistema de Registro de Visitantes para Ferias Comerciales

-- Usuarios adicionales
INSERT INTO usuarios (nombre, apellido, email, password, rol_id, activo, email_verificado, fecha_creacion) VALUES
('María', 'García', 'maria.garcia@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1, 1, NOW()),
('Carlos', 'López', 'carlos.lopez@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1, 1, NOW()),
('Ana', 'Martínez', 'ana.martinez@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 1, 1, NOW()),
('Roberto', 'Sánchez', 'roberto.sanchez@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 1, 1, NOW());

-- Eventos de ejemplo
INSERT INTO eventos (nombre, descripcion, fecha_inicio, fecha_fin, ubicacion, capacidad, tipo, estado, creado_por, fecha_creacion) VALUES
('Feria Tecnológica 2024', 'La feria más grande de tecnología de Latinoamérica', '2024-06-15 09:00:00', '2024-06-18 18:00:00', 'Centro de Convenciones, Ciudad de México', 5000, 'presencial', 'activo', 1, NOW()),
('Expo Salud 2024', 'Exposición de productos y servicios de salud', '2024-08-20 09:00:00', '2024-08-22 18:00:00', 'Expo Guadalajara', 3000, 'presencial', 'activo', 1, NOW()),
('Congreso Empresarial 2024', 'Reunión de líderes empresariales', '2024-10-10 09:00:00', '2024-10-12 18:00:00', 'Hotel Camino Real, Monterrey', 800, 'presencial', 'activo', 1, NOW());

-- Visitantes de ejemplo
INSERT INTO visitantes (nombre, apellido, email, telefono, empresa, cargo, pais, estado, ciudad, tipo_visitante, intereses, fecha_creacion) VALUES
('Juan', 'Pérez', 'juan.perez@email.com', '5512345678', 'TechCorp', 'Gerente de Ventas', 'México', 'CDMX', 'Ciudad de México', 'expositor', 'Tecnología, Software', NOW()),
('Laura', 'Rodríguez', 'laura.rodriguez@email.com', '5523456789', 'HealthCare Inc', 'Directora Médica', 'México', 'Jalisco', 'Guadalajara', 'general', 'Salud, Medicina', NOW()),
('Miguel', 'Hernández', 'miguel.hernandez@email.com', '5534567890', 'Business Solutions', 'CEO', 'México', 'Nuevo León', 'Monterrey', 'vip', 'Negocios, Inversiones', NOW()),
('Sofía', 'Gómez', 'sofia.gomez@email.com', '5545678901', 'Startup XYZ', 'Fundadora', 'México', 'CDMX', 'Ciudad de México', 'prensa', 'Tecnología, Startups', NOW()),
('Diego', 'Fernández', 'diego.fernandez@email.com', '5556789012', 'Consultora ABC', 'Consultor', 'México', 'Jalisco', 'Guadalajara', 'general', 'Consultoría, Servicios', NOW());

-- Registros de visitantes
INSERT INTO registros (visitante_id, evento_id, fecha_registro, estado) VALUES
(1, 1, NOW(), 'confirmado'),
(2, 2, NOW(), 'confirmado'),
(3, 3, NOW(), 'confirmado'),
(4, 1, NOW(), 'pendiente'),
(5, 2, NOW(), 'confirmado');

-- Expositores de ejemplo
INSERT INTO expositores (nombre, descripcion, email_contacto, telefono_contacto, sitio_web, pais, estado, ciudad, industria, tamano_empresa, estado, creado_por, fecha_creacion) VALUES
('TechCorp', 'Líder en soluciones tecnológicas empresariales', 'contacto@techcorp.com', '5512345678', 'https://techcorp.com', 'México', 'CDMX', 'Ciudad de México', 'Tecnología', 'grande', 'activo', 1, NOW()),
('HealthCare Inc', 'Innovación en productos médicos', 'info@healthcare.com', '5523456789', 'https://healthcare.com', 'México', 'Jalisco', 'Guadalajara', 'Salud', 'mediana', 'activo', 1, NOW()),
('Business Solutions', 'Consultoría estratégica para empresas', 'servicios@businesssolutions.com', '5534567890', 'https://businesssolutions.com', 'México', 'Nuevo León', 'Monterrey', 'Servicios', 'pequeña', 'activo', 1, NOW());

-- Stands de ejemplo
INSERT INTO stands (evento_id, expositor_id, numero_stand, ubicacion, tamano, tipo, precio, estado) VALUES
(1, 1, 'A-101', 'Pabellón A, Fila 1', '9x3', 'estándar', 15000, 'ocupado'),
(1, 2, 'B-205', 'Pabellón B, Fila 2', '6x3', 'estándar', 10000, 'ocupado'),
(2, 2, 'C-301', 'Pabellón C, Fila 3', '12x4', 'premium', 25000, 'ocupado'),
(3, 3, 'D-401', 'Pabellón D, Fila 4', '9x3', 'estándar', 15000, 'ocupado'),
(1, NULL, 'A-102', 'Pabellón A, Fila 1', '9x3', 'estándar', 15000, 'disponible');

-- Leads de ejemplo
INSERT INTO leads (visitante_id, expositor_id, evento_id, tipo_interes, prioridad, notas, estado, fecha_captura, capturado_por) VALUES
(1, 1, 1, 'producto', 'alta', 'Interesado en soluciones ERP', 'nuevo', NOW(), 2),
(2, 2, 2, 'servicio', 'media', 'Solicita información sobre equipos médicos', 'nuevo', NOW(), 2),
(3, 3, 3, 'colaboracion', 'alta', 'Posible alianza estratégica', 'contactado', NOW(), 2),
(4, 1, 1, 'informacion', 'baja', 'Solo información general', 'nuevo', NOW(), 2);

-- Reuniones de ejemplo
INSERT INTO reuniones (visitante_id, expositor_id, evento_id, fecha_hora, duracion, estado, ubicacion, notas, creado_por, fecha_creacion) VALUES
(1, 1, 1, '2024-06-15 10:00:00', 30, 'programada', 'Stand A-101', 'Reunión de presentación', 2, NOW()),
(2, 2, 2, '2024-08-20 14:00:00', 45, 'programada', 'Stand C-301', 'Demo de productos', 2, NOW()),
(3, 3, 3, '2024-10-10 11:00:00', 60, 'programada', 'Sala de reuniones', 'Discusión de alianza', 2, NOW());

-- Asistencia de ejemplo
INSERT INTO asistencia (registro_id, evento_id, visitante_id, fecha_hora_entrada, fecha_hora_salida, registrado_por) VALUES
(1, 1, 1, '2024-06-15 09:30:00', '2024-06-15 17:00:00', 2),
(2, 2, 2, '2024-08-20 09:15:00', NULL, 2),
(3, 3, 3, '2024-10-10 08:45:00', NULL, 2);

-- Badges de ejemplo
INSERT INTO badges (visitante_id, evento_id, registro_id, tipo_badge, codigo_acceso, estado, fecha_creacion) VALUES
(1, 1, 1, 'estandar', 'ABC12345', 'impreso', NOW()),
(2, 2, 2, 'estandar', 'DEF67890', 'impreso', NOW()),
(3, 3, 3, 'vip', 'GHI13579', 'pendiente', NOW());

-- Códigos QR de ejemplo
INSERT INTO codigos_qr (visitante_id, evento_id, registro_id, codigo_unico, ruta_imagen, estado, fecha_creacion) VALUES
(1, 1, 1, 'QR-' . MD5('1-1-' . NOW()) . '-001', '/uploads/qr-codes/qr_1.png', 'activo', NOW()),
(2, 2, 2, 'QR-' . MD5('2-2-' . NOW()) . '-002', '/uploads/qr-codes/qr_2.png', 'activo', NOW()),
(3, 3, 3, 'QR-' . MD5('3-3-' . NOW()) . '-003', '/uploads/qr-codes/qr_3.png', 'activo', NOW());

-- Logs de auditoría de ejemplo
INSERT INTO auditoria (usuario_id, accion, modulo, descripcion, ip_address, fecha_creacion) VALUES
(1, 'crear', 'eventos', 'Evento Feria Tecnológica 2024 creado', '192.168.1.1', NOW()),
(1, 'crear', 'usuarios', 'Usuario María García creado', '192.168.1.1', NOW()),
(2, 'crear', 'visitantes', 'Visitante Juan Pérez registrado', '192.168.1.2', NOW()),
(2, 'checkin_crear', 'asistencia', 'Check-in registrado para Juan Pérez', '192.168.1.2', NOW()),
(1, 'login', 'auth', 'Usuario admin inició sesión', '192.168.1.1', NOW());

-- Notificaciones de ejemplo
INSERT INTO notificaciones (usuario_id, tipo, titulo, mensaje, datos, leida, fecha_envio) VALUES
(2, 'evento', 'Nuevo Evento Creado', 'Se ha creado el evento Feria Tecnológica 2024', '{"evento_id": 1}', 1, NOW()),
(2, 'registro', 'Nuevo Visitante', 'Se ha registrado Juan Pérez', '{"visitante_id": 1}', 0, NOW()),
(3, 'lead', 'Nuevo Lead Capturado', 'Se ha capturado un lead de TechCorp', '{"lead_id": 1}', 1, NOW());
