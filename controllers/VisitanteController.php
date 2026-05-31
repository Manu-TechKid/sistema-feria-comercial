<?php
/**
 * Controlador Visitante
 * Gestión de visitantes y registros
 */

class VisitanteController extends Controller {
    
    /**
     * Muestra lista de visitantes
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('visitantes.ver');
        
        $page = $this->get('page', 1);
        $search = $this->get('search', '');
        $tipo = $this->get('tipo', '');
        $eventoId = $this->get('evento', '');
        
        $visitanteModel = $this->model('Visitante');
        
        if (!empty($search)) {
            $result = $visitanteModel->search($search, $page);
        } elseif (!empty($tipo)) {
            $result = $visitanteModel->getByType($tipo, $page);
        } else {
            $result = $visitanteModel->paginate($page);
        }
        
        // Obtener eventos para filtro
        $eventoModel = $this->model('Evento');
        $eventos = $eventoModel->all();
        
        $this->view('visitante/index', [
            'title' => 'Visitantes - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'visitantes' => $result['data'],
            'pagination' => $result['pagination'],
            'search' => $search,
            'tipo' => $tipo,
            'evento' => $eventoId,
            'eventos' => $eventos
        ]);
    }
    
    /**
     * Muestra formulario de registro (admin)
     */
    public function register() {
        $this->requireAuth();
        $this->requirePermission('visitantes.crear');
        
        // Obtener eventos activos
        $eventoModel = $this->model('Evento');
        $eventos = $eventoModel->getActiveEvents();
        
        $this->view('visitante/register', [
            'title' => 'Registrar Visitante - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'eventos' => $eventos,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa registro de visitante (admin)
     */
    public function store() {
        $this->requireAuth();
        $this->requirePermission('visitantes.crear');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        try {
            $this->db->beginTransaction();
            
            // Datos del visitante
            $visitanteData = [
                'nombre' => $this->postSanitized('nombre'),
                'apellido' => $this->postSanitized('apellido'),
                'empresa' => $this->postSanitized('empresa'),
                'cargo' => $this->postSanitized('cargo'),
                'email' => $this->postSanitized('email'),
                'telefono' => $this->postSanitized('telefono'),
                'pais' => $this->postSanitized('pais', 'México'),
                'estado' => $this->postSanitized('estado'),
                'ciudad' => $this->postSanitized('ciudad'),
                'direccion' => $this->postSanitized('direccion'),
                'codigo_postal' => $this->postSanitized('codigo_postal'),
                'industria' => $this->postSanitized('industria'),
                'sitio_web' => $this->postSanitized('sitio_web'),
                'tipo_visitante' => $this->post('tipo_visitante', 'general'),
                'notas' => $this->postSanitized('notas'),
                'intereses' => $this->post('intereses'),
                'fuente_registro' => 'admin',
                'aprobado' => 1
            ];
            
            // Validaciones
            if (empty($visitanteData['nombre']) || empty($visitanteData['apellido']) || empty($visitanteData['email'])) {
                $this->error('Por favor complete los campos requeridos');
            }
            
            if (!$this->security->validateEmail($visitanteData['email'])) {
                $this->error('Email inválido');
            }
            
            $visitanteModel = $this->model('Visitante');
            
            // Verificar si el email ya existe
            if ($visitanteModel->exists(['email' => $visitanteData['email']])) {
                // Si existe, obtener el visitante existente
                $visitante = $visitanteModel->findByEmail($visitanteData['email']);
                $visitanteId = $visitante['id'];
            } else {
                // Crear nuevo visitante
                $visitanteId = $visitanteModel->create($visitanteData);
                if (!$visitanteId) {
                    $this->db->rollBack();
                    $this->error('Error al crear visitante');
                }
            }
            
            // Registrar en evento si se seleccionó
            $eventoId = $this->post('evento_id');
            if ($eventoId) {
                $registroModel = $this->model('Registro');
                $codigoRegistro = $this->generateUniqueCode();
                
                $registroData = [
                    'visitante_id' => $visitanteId,
                    'evento_id' => $eventoId,
                    'codigo_registro' => $codigoRegistro,
                    'tipo_registro' => 'admin',
                    'estado' => 'confirmado',
                    'confirmado_por' => $this->session->getUserId()
                ];
                
                $registroId = $registroModel->create($registroData);
                
                if (!$registroId) {
                    $this->db->rollBack();
                    $this->error('Error al registrar en evento');
                }
                
                // Generar código QR
                $qrModel = $this->model('CodigoQr');
                $qrModel->generateForRegistration($registroId, $visitanteId, $eventoId);
                
                // Actualizar capacidad del evento
                $eventoModel = $this->model('Evento');
                $eventoModel->updateCapacity($eventoId);
            }
            
            $this->db->commit();
            
            $this->audit('visitante_crear', 'Visitante registrado', ['visitante_id' => $visitanteId, 'email' => $visitanteData['email']]);
            $this->success(['visitante_id' => $visitanteId], 'Visitante registrado exitosamente');
            
        } catch (Exception $e) {
            $this->db->rollBack();
            $this->error('Error al registrar visitante: ' . $e->getMessage());
        }
    }
    
    /**
     * Muestra formulario de registro online (público)
     */
    public function registerOnline() {
        $eventoId = $this->get('evento');
        
        // Obtener evento si se especificó
        $evento = null;
        if ($eventoId) {
            $eventoModel = $this->model('Evento');
            $evento = $eventoModel->find($eventoId);
        }
        
        $this->view('visitante/register-online', [
            'title' => 'Registro - ' . SITE_NAME,
            'evento' => $evento,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa registro online
     */
    public function processOnline() {
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        try {
            $this->db->beginTransaction();
            
            // Datos del visitante
            $visitanteData = [
                'nombre' => $this->postSanitized('nombre'),
                'apellido' => $this->postSanitized('apellido'),
                'empresa' => $this->postSanitized('empresa'),
                'cargo' => $this->postSanitized('cargo'),
                'email' => $this->postSanitized('email'),
                'telefono' => $this->postSanitized('telefono'),
                'pais' => $this->postSanitized('pais', 'México'),
                'estado' => $this->postSanitized('estado'),
                'ciudad' => $this->postSanitized('ciudad'),
                'industria' => $this->postSanitized('industria'),
                'sitio_web' => $this->postSanitized('sitio_web'),
                'tipo_visitante' => $this->post('tipo_visitante', 'general'),
                'fuente_registro' => 'online',
                'aprobado' => 1
            ];
            
            // Validaciones
            if (empty($visitanteData['nombre']) || empty($visitanteData['apellido']) || empty($visitanteData['email'])) {
                $this->error('Por favor complete los campos requeridos');
            }
            
            if (!$this->security->validateEmail($visitanteData['email'])) {
                $this->error('Email inválido');
            }
            
            $visitanteModel = $this->model('Visitante');
            
            // Verificar si el email ya existe
            if ($visitanteModel->exists(['email' => $visitanteData['email']])) {
                $visitante = $visitanteModel->findByEmail($visitanteData['email']);
                $visitanteId = $visitante['id'];
            } else {
                $visitanteId = $visitanteModel->create($visitanteData);
                if (!$visitanteId) {
                    $this->db->rollBack();
                    $this->error('Error al crear visitante');
                }
            }
            
            // Registrar en evento si se seleccionó
            $eventoId = $this->post('evento_id');
            if ($eventoId) {
                $registroModel = $this->model('Registro');
                $codigoRegistro = $this->generateUniqueCode();
                
                $registroData = [
                    'visitante_id' => $visitanteId,
                    'evento_id' => $eventoId,
                    'codigo_registro' => $codigoRegistro,
                    'tipo_registro' => 'online',
                    'estado' => 'confirmado'
                ];
                
                $registroId = $registroModel->create($registroData);
                
                if (!$registroId) {
                    $this->db->rollBack();
                    $this->error('Error al registrar en evento');
                }
                
                // Generar código QR
                $qrModel = $this->model('CodigoQr');
                $qrModel->generateForRegistration($registroId, $visitanteId, $eventoId);
                
                // Actualizar capacidad del evento
                $eventoModel = $this->model('Evento');
                $eventoModel->updateCapacity($eventoId);
                
                // Enviar email de confirmación
                $evento = $eventoModel->find($eventoId);
                $this->sendConfirmationEmail($visitanteData, $evento, $codigoRegistro);
            }
            
            $this->db->commit();
            
            $this->success(['visitante_id' => $visitanteId], 'Registro exitoso. Revisa tu email para confirmación.');
            
        } catch (Exception $e) {
            $this->db->rollBack();
            $this->error('Error al registrar: ' . $e->getMessage());
        }
    }
    
    /**
     * Muestra detalles de un visitante
     */
    public function show($id) {
        $this->requireAuth();
        $this->requirePermission('visitantes.ver');
        
        $visitanteModel = $this->model('Visitante');
        $visitante = $visitanteModel->find($id);
        
        if (!$visitante) {
            $this->session->setFlash('error', 'Visitante no encontrado');
            Router::redirect('/visitantes');
        }
        
        // Obtener historial de eventos
        $eventHistory = $visitanteModel->getEventHistory($id);
        
        // Obtener estadísticas de asistencia
        $attendanceStats = $visitanteModel->getAttendanceStats($id);
        
        $this->view('visitante/show', [
            'title' => 'Detalle de Visitante - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'visitante' => $visitante,
            'event_history' => $eventHistory,
            'attendance_stats' => $attendanceStats
        ]);
    }
    
    /**
     * Muestra formulario de edición
     */
    public function edit($id) {
        $this->requireAuth();
        $this->requirePermission('visitantes.editar');
        
        $visitanteModel = $this->model('Visitante');
        $visitante = $visitanteModel->find($id);
        
        if (!$visitante) {
            $this->session->setFlash('error', 'Visitante no encontrado');
            Router::redirect('/visitantes');
        }
        
        $this->view('visitante/edit', [
            'title' => 'Editar Visitante - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'visitante' => $visitante,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa actualización de visitante
     */
    public function update($id) {
        $this->requireAuth();
        $this->requirePermission('visitantes.editar');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        $visitanteModel = $this->model('Visitante');
        $visitante = $visitanteModel->find($id);
        
        if (!$visitante) {
            $this->error('Visitante no encontrado');
        }
        
        $data = [
            'nombre' => $this->postSanitized('nombre'),
            'apellido' => $this->postSanitized('apellido'),
            'empresa' => $this->postSanitized('empresa'),
            'cargo' => $this->postSanitized('cargo'),
            'email' => $this->postSanitized('email'),
            'telefono' => $this->postSanitized('telefono'),
            'pais' => $this->postSanitized('pais'),
            'estado' => $this->postSanitized('estado'),
            'ciudad' => $this->postSanitized('ciudad'),
            'direccion' => $this->postSanitized('direccion'),
            'codigo_postal' => $this->postSanitized('codigo_postal'),
            'industria' => $this->postSanitized('industria'),
            'sitio_web' => $this->postSanitized('sitio_web'),
            'tipo_visitante' => $this->post('tipo_visitante'),
            'notas' => $this->postSanitized('notas'),
            'intereses' => $this->post('intereses')
        ];
        
        if (empty($data['nombre']) || empty($data['apellido']) || empty($data['email'])) {
            $this->error('Por favor complete los campos requeridos');
        }
        
        if ($visitanteModel->update($id, $data)) {
            $this->audit('visitante_editar', 'Visitante actualizado', ['visitante_id' => $id, 'email' => $data['email']]);
            $this->success([], 'Visitante actualizado exitosamente');
        }
        
        $this->error('Error al actualizar visitante');
    }
    
    /**
     * Elimina un visitante
     */
    public function delete($id) {
        $this->requireAuth();
        $this->requirePermission('visitantes.eliminar');
        
        $visitanteModel = $this->model('Visitante');
        $visitante = $visitanteModel->find($id);
        
        if (!$visitante) {
            $this->error('Visitante no encontrado');
        }
        
        if ($visitanteModel->delete($id)) {
            $this->audit('visitante_eliminar', 'Visitante eliminado', ['visitante_id' => $id, 'email' => $visitante['email']]);
            $this->success([], 'Visitante eliminado exitosamente');
        }
        
        $this->error('Error al eliminar visitante');
    }
    
    /**
     * Genera código único
     */
    private function generateUniqueCode() {
        do {
            $code = 'REG-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while ($this->db->query("SELECT COUNT(*) FROM registros WHERE codigo_registro = '{$code}'")->fetchColumn() > 0);
        
        return $code;
    }
    
    /**
     * Envía email de confirmación
     */
    private function sendConfirmationEmail($visitante, $evento, $codigo) {
        $subject = 'Confirmación de Registro - ' . $evento['nombre'];
        $body = "
        <html>
        <head>
            <title>Confirmación de Registro</title>
        </head>
        <body>
            <h2>Hola {$visitante['nombre']} {$visitante['apellido']}</h2>
            <p>Tu registro para el evento <strong>{$evento['nombre']}</strong> ha sido confirmado.</p>
            <p><strong>Código de Registro:</strong> {$codigo}</p>
            <p><strong>Fecha:</strong> " . date('d/m/Y', strtotime($evento['fecha_inicio'])) . "</p>
            <p><strong>Ubicación:</strong> {$evento['ciudad'] ?? $evento['ubicacion']}</p>
            <p>Por favor presenta este código o tu código QR al llegar al evento.</p>
            <p>¡Te esperamos!</p>
        </body>
        </html>
        ";
        
        $this->sendEmail($visitante['email'], $subject, $body);
    }
    
    /**
     * Obtiene usuario actual
     */
    private function getCurrentUser() {
        return [
            'id' => $this->session->getUserId(),
            'nombre' => $this->session->get('user_nombre'),
            'apellido' => $this->session->get('user_apellido'),
            'email' => $this->session->get('user_email'),
            'rol' => $this->session->get('user_rol'),
            'foto' => $this->session->get('user_foto')
        ];
    }
}
