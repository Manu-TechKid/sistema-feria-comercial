<?php
/**
 * Controlador Reunion
 * Gestión de reuniones/citas
 */

class ReunionController extends Controller {
    
    /**
     * Muestra lista de reuniones
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('reuniones.ver');
        
        $page = $this->get('page', 1);
        $eventoId = $this->get('evento', '');
        $expositorId = $this->get('expositor', '');
        
        $reunionModel = $this->model('Reunion');
        
        if ($eventoId) {
            $result = $reunionModel->getByEvent($eventoId, $page);
        } elseif ($expositorId) {
            $result = $reunionModel->getByExhibitor($expositorId, $page);
        } else {
            // Obtener todas las reuniones
            $sql = "SELECT r.*, v.nombre, v.apellido, v.email, ex.nombre as expositor_nombre, e.nombre as evento_nombre 
                    FROM reuniones r 
                    INNER JOIN visitantes v ON r.visitante_id = v.id 
                    LEFT JOIN expositores ex ON r.expositor_id = ex.id 
                    INNER JOIN eventos e ON r.evento_id = e.id 
                    ORDER BY r.fecha_hora ASC";
            
            $itemsPerPage = ITEMS_PER_PAGE;
            $offset = ($page - 1) * $itemsPerPage;
            $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
            
            $stmt = $this->db->query($sql);
            $data = $stmt->fetchAll();
            
            // Contar total
            $countSql = "SELECT COUNT(*) FROM reuniones";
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
        
        // Obtener eventos y expositores para filtros
        $eventoModel = $this->model('Evento');
        $eventos = $eventoModel->all();
        
        $expositorModel = $this->model('Expositor');
        $expositores = $expositorModel->all();
        
        $this->view('reunion/index', [
            'title' => 'Reuniones - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'reuniones' => $result['data'],
            'pagination' => $result['pagination'],
            'evento' => $eventoId,
            'expositor' => $expositorId,
            'eventos' => $eventos,
            'expositores' => $expositores
        ]);
    }
    
    /**
     * Muestra formulario de creación
     */
    public function create() {
        $this->requireAuth();
        $this->requirePermission('reuniones.crear');
        
        // Obtener eventos y expositores activos
        $eventoModel = $this->model('Evento');
        $eventos = $eventoModel->getActiveEvents();
        
        $expositorModel = $this->model('Expositor');
        $expositores = $expositorModel->getActive();
        
        $this->view('reunion/create', [
            'title' => 'Programar Reunión - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'eventos' => $eventos,
            'expositores' => $expositores,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa creación de reunión
     */
    public function store() {
        $this->requireAuth();
        $this->requirePermission('reuniones.crear');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        $data = [
            'visitante_id' => $this->post('visitante_id'),
            'expositor_id' => $this->post('expositor_id'),
            'evento_id' => $this->post('evento_id'),
            'fecha_hora' => $this->post('fecha_hora'),
            'duracion' => $this->post('duracion', 30),
            'estado' => 'programada',
            'ubicacion' => $this->postSanitized('ubicacion'),
            'notas' => $this->postSanitized('notas'),
            'creado_por' => $this->session->getUserId()
        ];
        
        // Validaciones
        if (empty($data['visitante_id']) || empty($data['evento_id']) || empty($data['fecha_hora'])) {
            $this->error('Por favor complete los campos requeridos');
        }
        
        // Verificar disponibilidad
        $reunionModel = $this->model('Reunion');
        if (!$reunionModel->checkAvailability($data['fecha_hora'], $data['duracion'], $data['expositor_id'])) {
            $this->error('El horario seleccionado no está disponible');
        }
        
        $reunionId = $reunionModel->create($data);
        
        if ($reunionId) {
            $this->audit('reunion_crear', 'Reunión programada', ['reunion_id' => $reunionId, 'visitante_id' => $data['visitante_id']]);
            $this->success(['reunion_id' => $reunionId], 'Reunión programada exitosamente');
        }
        
        $this->error('Error al programar reunión');
    }
    
    /**
     * Actualiza estado de reunión
     */
    public function updateStatus($id) {
        $this->requireAuth();
        $this->requirePermission('reuniones.editar');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $estado = $this->post('estado');
        
        $reunionModel = $this->model('Reunion');
        if ($reunionModel->updateStatus($id, $estado)) {
            $this->audit('reunion_estado', 'Estado de reunión actualizado', ['reunion_id' => $id, 'estado' => $estado]);
            $this->success([], 'Estado actualizado exitosamente');
        }
        
        $this->error('Error al actualizar estado');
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
