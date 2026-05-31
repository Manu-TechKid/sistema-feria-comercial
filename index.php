<?php
/**
 * Punto de Entrada Principal
 * Sistema de Registro de Visitantes para Ferias Comerciales
 */

// Iniciar sesión
session_name(SESSION_NAME);
session_start();

// Cargar configuración
require_once __DIR__ . '/config/config.php';

// Cargar clases core
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Security.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/View.php';

// Cargar helpers
require_once __DIR__ . '/includes/functions.php';

// Establecer conexión a base de datos
$db = Database::getInstance();

// Inicializar Router
$router = new Router();

// Definir rutas
$router->add('/', 'HomeController@index');
$router->add('/login', 'AuthController@login');
$router->add('/logout', 'AuthController@logout');
$router->add('/registro', 'AuthController@register');
$router->add('/recuperar-password', 'AuthController@forgotPassword');
$router->add('/reset-password', 'AuthController@resetPassword');
$router->add('/verificar-email', 'AuthController@verifyEmail');
$router->add('/configurar-2fa', 'AuthController@setup2FA');
$router->add('/dashboard', 'DashboardController@index');
$router->add('/dashboard/chart-data', 'DashboardController@getChartData');
$router->add('/eventos', 'EventoController@index');
$router->add('/eventos/crear', 'EventoController@create');
$router->add('/eventos/guardar', 'EventoController@store');
$router->add('/eventos/editar/(\d+)', 'EventoController@edit');
$router->add('/eventos/actualizar/(\d+)', 'EventoController@update');
$router->add('/eventos/eliminar/(\d+)', 'EventoController@delete');
$router->add('/eventos/ver/(\d+)', 'EventoController@show');
$router->add('/eventos/clonar/(\d+)', 'EventoController@clone');
$router->add('/visitantes', 'VisitanteController@index');
$router->add('/visitantes/registro', 'VisitanteController@register');
$router->add('/visitantes/guardar', 'VisitanteController@store');
$router->add('/visitantes/registro-online', 'VisitanteController@registerOnline');
$router->add('/visitantes/procesar-online', 'VisitanteController@processOnline');
$router->add('/visitantes/editar/(\d+)', 'VisitanteController@edit');
$router->add('/visitantes/actualizar/(\d+)', 'VisitanteController@update');
$router->add('/visitantes/eliminar/(\d+)', 'VisitanteController@delete');
$router->add('/visitantes/ver/(\d+)', 'VisitanteController@show');
$router->add('/qr/escanear', 'QrController@scan');
$router->add('/qr/validar', 'QrController@validate');
$router->add('/qr/generar/(\d+)', 'QrController@generate');
$router->add('/qr/ver/(\d+)', 'QrController@show');
$router->add('/asistencia', 'AsistenciaController@index');
$router->add('/asistencia/actual', 'AsistenciaController@current');
$router->add('/asistencia/checkout/(\d+)', 'AsistenciaController@checkout');
$router->add('/asistencia/estadisticas/(\d+)', 'AsistenciaController@stats');
$router->add('/badges', 'BadgeController@index');
$router->add('/badges/generar/(\d+)', 'BadgeController@generate');
$router->add('/badges/imprimir/(\d+)', 'BadgeController@print');
$router->add('/badges/imprimir-lote', 'BadgeController@printBatch');
$router->add('/expositores', 'ExpositorController@index');
$router->add('/expositores/crear', 'ExpositorController@create');
$router->add('/expositores/guardar', 'ExpositorController@store');
$router->add('/expositores/editar/(\d+)', 'ExpositorController@edit');
$router->add('/expositores/actualizar/(\d+)', 'ExpositorController@update');
$router->add('/expositores/eliminar/(\d+)', 'ExpositorController@delete');
$router->add('/expositores/ver/(\d+)', 'ExpositorController@show');
$router->add('/leads', 'LeadController@index');
$router->add('/leads/capturar', 'LeadController@create');
$router->add('/leads/guardar', 'LeadController@store');
$router->add('/leads/ver/(\d+)', 'LeadController@show');
$router->add('/leads/actualizar-estado/(\d+)', 'LeadController@updateStatus');
$router->add('/reuniones', 'ReunionController@index');
$router->add('/reuniones/programar', 'ReunionController@create');
$router->add('/reuniones/guardar', 'ReunionController@store');
$router->add('/reuniones/actualizar-estado/(\d+)', 'ReunionController@updateStatus');
$router->add('/reportes', 'ReportController@index');
$router->add('/reportes/visitantes', 'ReportController@visitors');
$router->add('/reportes/asistencia', 'ReportController@attendance');
$router->add('/reportes/leads', 'ReportController@leads');
$router->add('/auditoria', 'AuditoriaController@index');

// Rutas de API
$router->add('/api/v1/eventos', 'ApiEventosController@index');
$router->add('/api/v1/eventos/(\d+)', 'ApiEventosController@show');
$router->add('/api/v1/eventos/crear', 'ApiEventosController@create');
$router->add('/api/v1/eventos/actualizar/(\d+)', 'ApiEventosController@update');
$router->add('/api/v1/eventos/eliminar/(\d+)', 'ApiEventosController@delete');
$router->add('/api/v1/visitantes', 'ApiVisitantesController@index');
$router->add('/api/v1/visitantes/buscar', 'ApiVisitantesController@search');
$router->add('/api/v1/visitantes/(\d+)', 'ApiVisitantesController@show');
$router->add('/api/v1/visitantes/crear', 'ApiVisitantesController@create');
$router->add('/api/v1/visitantes/actualizar/(\d+)', 'ApiVisitantesController@update');
$router->add('/sms/config', 'SmsController@config');
$router->add('/sms/prueba', 'SmsController@sendTest');
$router->add('/documentos', 'DocumentoController@index');
$router->add('/documentos/subir', 'DocumentoController@upload');
$router->add('/documentos/descargar/(\d+)', 'DocumentoController@download');
$router->add('/documentos/eliminar/(\d+)', 'DocumentoController@delete');

// Despachar la ruta
$router->dispatch();
