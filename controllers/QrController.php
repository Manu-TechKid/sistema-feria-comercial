<?php
/**
 * Controlador QR
 * Gestión de códigos QR
 */

class QrController extends Controller {
    
    /**
     * Muestra página de escaneo QR
     */
    public function scan() {
        $this->requireAuth();
        $this->requirePermission('qr.escanear');
        
        // Obtener eventos activos
        $eventoModel = $this->model('Evento');
        $eventos = $eventoModel->getActiveEvents();
        
        $this->view('qr/scan', [
            'title' => 'Escanear Código QR - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'eventos' => $eventos
        ]);
    }
    
    /**
     * Valida un código QR
     */
    public function validate() {
        $this->requireAuth();
        $this->requirePermission('qr.escanear');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $codigo = $this->post('codigo');
        $eventoId = $this->post('evento_id');
        
        if (empty($codigo)) {
            $this->error('Código QR requerido');
        }
        
        $qrModel = $this->model('CodigoQr');
        $qr = $qrModel->validate($codigo, $eventoId);
        
        if (!$qr) {
            $this->error('Código QR inválido o expirado');
        }
        
        // Verificar estado del registro
        if ($qr['estado_registro'] !== 'confirmado') {
            $this->error('El registro no está confirmado');
        }
        
        // Verificar si ya tiene check-in
        $asistenciaModel = $this->model('Asistencia');
        $asistencia = $asistenciaModel->findByRegistration($qr['registro_id']);
        
        if ($asistencia) {
            // Ya tiene check-in, mostrar información
            $this->success([
                'visitante' => [
                    'nombre' => $qr['nombre'],
                    'apellido' => $qr['apellido'],
                    'email' => $qr['email']
                ],
                'evento' => $qr['evento_nombre'],
                'checkin' => [
                    'fecha' => $asistencia['fecha_hora_entrada'],
                    'checkout' => $asistencia['fecha_hora_salida']
                ],
                'ya_registrado' => true
            ], 'Visitante ya tiene check-in registrado');
        }
        
        // Registrar check-in
        $asistenciaId = $asistenciaModel->create([
            'registro_id' => $qr['registro_id'],
            'evento_id' => $qr['evento_id'],
            'visitante_id' => $qr['visitante_id'],
            'fecha_hora_entrada' => date('Y-m-d H:i:s'),
            'registrado_por' => $this->session->getUserId()
        ]);
        
        if ($asistenciaId) {
            $this->audit('checkin_crear', 'Check-in registrado', [
                'asistencia_id' => $asistenciaId,
                'visitante' => $qr['nombre'] . ' ' . $qr['apellido'],
                'evento' => $qr['evento_nombre']
            ]);
            
            $this->success([
                'visitante' => [
                    'nombre' => $qr['nombre'],
                    'apellido' => $qr['apellido'],
                    'email' => $qr['email']
                ],
                'evento' => $qr['evento_nombre'],
                'checkin' => [
                    'fecha' => date('Y-m-d H:i:s')
                ],
                'ya_registrado' => false
            ], 'Check-in registrado exitosamente');
        }
        
        $this->error('Error al registrar check-in');
    }
    
    /**
     * Genera código QR para un registro
     */
    public function generate($registroId) {
        $this->requireAuth();
        $this->requirePermission('qr.generar');
        
        $registroModel = $this->model('Registro');
        $registro = $registroModel->find($registroId);
        
        if (!$registro) {
            $this->error('Registro no encontrado');
        }
        
        $qrModel = $this->model('CodigoQr');
        $qr = $qrModel->reissue($registroId);
        
        if ($qr) {
            $this->audit('qr_generar', 'Código QR regenerado', ['registro_id' => $registroId]);
            $this->success(['qr_url' => $qr['ruta_imagen']], 'Código QR regenerado exitosamente');
        }
        
        $this->error('Error al generar código QR');
    }
    
    /**
     * Muestra código QR de un registro
     */
    public function show($registroId) {
        $this->requireAuth();
        $this->requirePermission('qr.ver');
        
        $qrModel = $this->model('CodigoQr');
        $sql = "SELECT qr.*, v.nombre, v.apellido, e.nombre as evento_nombre 
                FROM codigos_qr qr 
                INNER JOIN visitantes v ON qr.visitante_id = v.id 
                INNER JOIN eventos e ON qr.evento_id = e.id 
                WHERE qr.registro_id = :registro_id AND qr.estado = 'activo' 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['registro_id' => $registroId]);
        $qr = $stmt->fetch();
        
        if (!$qr) {
            $this->session->setFlash('error', 'Código QR no encontrado');
            Router::redirect('/dashboard');
        }
        
        $this->view('qr/show', [
            'title' => 'Código QR - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'qr' => $qr
        ]);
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
