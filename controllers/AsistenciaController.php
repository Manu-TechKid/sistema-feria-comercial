<?php
/**
 * Controlador Asistencia
 * Gestión de check-in/check-out
 */

class AsistenciaController extends Controller {
    
    /**
     * Muestra lista de asistencias
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('asistencia.ver');
        
        $page = $this->get('page', 1);
        $eventoId = $this->get('evento', '');
        
        $asistenciaModel = $this->model('Asistencia');
        
        if ($eventoId) {
            $result = $asistenciaModel->getByEvent($eventoId, $page);
        } else {
            // Obtener todas las asistencias
            $sql = "SELECT a.*, v.nombre, v.apellido, v.email, v.empresa, e.nombre as evento_nombre 
                    FROM asistencia a 
                    INNER JOIN visitantes v ON a.visitante_id = v.id 
                    INNER JOIN eventos e ON a.evento_id = e.id 
                    ORDER BY a.fecha_hora_entrada DESC";
            
            $itemsPerPage = ITEMS_PER_PAGE;
            $offset = ($page - 1) * $itemsPerPage;
            $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
            
            $stmt = $this->db->query($sql);
            $data = $stmt->fetchAll();
            
            // Contar total
            $countSql = "SELECT COUNT(*) FROM asistencia";
            $total = $this->db->query($countSql)->fetchColumn();
            
            $totalPages = ceil($total / $itemsPerPage);
            
            $result = [
                'data' => $data,
                'pagination' => [
                    'total' => $total,
                    'page' => $page,
                    'items_per_page' => $itemsPerPage,
                    'total_pages' => $totalPages,
                    'has_next' => $page < $totalPages,
                    'has_prev' => $page > 1
                ]
            ];
        }
        
        // Obtener eventos para filtro
        $eventoModel = $this->model('Evento');
        $eventos = $eventoModel->all();
        
        $this->view('asistencia/index', [
            'title' => 'Asistencia - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'asistencias' => $result['data'],
            'pagination' => $result['pagination'],
            'evento' => $eventoId,
            'eventos' => $eventos
        ]);
    }
    
    /**
     * Muestra asistencias actuales (dentro del evento)
     */
    public function current() {
        $this->requireAuth();
        $this->requirePermission('asistencia.ver');
        
        $eventoId = $this->get('evento');
        
        if (!$eventoId) {
            $this->session->setFlash('error', 'Evento no especificado');
            Router::redirect('/asistencia');
        }
        
        $asistenciaModel = $this->model('Asistencia');
        $asistencias = $asistenciaModel->getCurrentAttendees($eventoId);
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($eventoId);
        
        $this->view('asistencia/current', [
            'title' => 'Asistentes Actuales - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'asistencias' => $asistencias,
            'evento' => $evento
        ]);
    }
    
    /**
     * Registra check-out
     */
    public function checkout($asistenciaId) {
        $this->requireAuth();
        $this->requirePermission('asistencia.editar');
        
        $asistenciaModel = $this->model('Asistencia');
        $asistencia = $this->db->query("SELECT * FROM asistencia WHERE id = {$asistenciaId}")->fetch();
        
        if (!$asistencia) {
            $this->error('Asistencia no encontrada');
        }
        
        if ($asistencia['fecha_hora_salida']) {
            $this->error('El check-out ya fue registrado');
        }
        
        if ($asistenciaModel->checkout($asistenciaId)) {
            $this->audit('checkout_crear', 'Check-out registrado', ['asistencia_id' => $asistenciaId]);
            $this->success([], 'Check-out registrado exitosamente');
        }
        
        $this->error('Error al registrar check-out');
    }
    
    /**
     * Muestra estadísticas de asistencia
     */
    public function stats($eventoId) {
        $this->requireAuth();
        $this->requirePermission('asistencia.ver');
        
        $asistenciaModel = $this->model('Asistencia');
        $stats = $asistenciaModel->getStatsByEvent($eventoId);
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($eventoId);
        
        $this->json([
            'evento' => $evento['nombre'],
            'stats' => $stats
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
