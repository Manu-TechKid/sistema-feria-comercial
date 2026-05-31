<?php
/**
 * Controlador Lead
 * Gestión de leads
 */

class LeadController extends Controller {
    
    /**
     * Muestra lista de leads
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('leads.ver');
        
        $page = $this->get('page', 1);
        $eventoId = $this->get('evento', '');
        $expositorId = $this->get('expositor', '');
        
        $leadModel = $this->model('Lead');
        
        if ($eventoId) {
            $result = $leadModel->getByEvent($eventoId, $page);
        } elseif ($expositorId) {
            $result = $leadModel->getByExhibitor($expositorId, $page);
        } else {
            // Obtener todos los leads
            $sql = "SELECT l.*, v.nombre, v.apellido, v.email, v.empresa, ex.nombre as expositor_nombre, e.nombre as evento_nombre 
                    FROM leads l 
                    INNER JOIN visitantes v ON l.visitante_id = v.id 
                    LEFT JOIN expositores ex ON l.expositor_id = ex.id 
                    INNER JOIN eventos e ON l.evento_id = e.id 
                    ORDER BY l.fecha_captura DESC";
            
            $itemsPerPage = ITEMS_PER_PAGE;
            $offset = ($page - 1) * $itemsPerPage;
            $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
            
            $stmt = $this->db->query($sql);
            $data = $stmt->fetchAll();
            
            // Contar total
            $countSql = "SELECT COUNT(*) FROM leads";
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
        
        $this->view('lead/index', [
            'title' => 'Leads - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'leads' => $result['data'],
            'pagination' => $result['pagination'],
            'evento' => $eventoId,
            'expositor' => $expositorId,
            'eventos' => $eventos,
            'expositores' => $expositores
        ]);
    }
    
    /**
     * Muestra formulario de captura
     */
    public function create() {
        $this->requireAuth();
        $this->requirePermission('leads.crear');
        
        // Obtener eventos y expositores activos
        $eventoModel = $this->model('Evento');
        $eventos = $eventoModel->getActiveEvents();
        
        $expositorModel = $this->model('Expositor');
        $expositores = $expositorModel->getActive();
        
        $this->view('lead/create', [
            'title' => 'Capturar Lead - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'eventos' => $eventos,
            'expositores' => $expositores,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa captura de lead
     */
    public function store() {
        $this->requireAuth();
        $this->requirePermission('leads.crear');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        $data = [
            'visitante_id' => $this->post('visitante_id'),
            'expositor_id' => $this->post('expositor_id'),
            'evento_id' => $this->post('evento_id'),
            'tipo_interes' => $this->post('tipo_interes'),
            'prioridad' => $this->post('prioridad', 'media'),
            'notas' => $this->postSanitized('notas'),
            'estado' => 'nuevo',
            'capturado_por' => $this->session->getUserId()
        ];
        
        // Validaciones
        if (empty($data['visitante_id']) || empty($data['evento_id'])) {
            $this->error('Por favor complete los campos requeridos');
        }
        
        $leadModel = $this->model('Lead');
        $leadId = $leadModel->create($data);
        
        if ($leadId) {
            $this->audit('lead_crear', 'Lead capturado', ['lead_id' => $leadId, 'visitante_id' => $data['visitante_id']]);
            $this->success(['lead_id' => $leadId], 'Lead capturado exitosamente');
        }
        
        $this->error('Error al capturar lead');
    }
    
    /**
     * Muestra detalles de un lead
     */
    public function show($id) {
        $this->requireAuth();
        $this->requirePermission('leads.ver');
        
        $sql = "SELECT l.*, v.nombre, v.apellido, v.email, v.telefono, v.empresa, 
                ex.nombre as expositor_nombre, e.nombre as evento_nombre 
                FROM leads l 
                INNER JOIN visitantes v ON l.visitante_id = v.id 
                LEFT JOIN expositores ex ON l.expositor_id = ex.id 
                INNER JOIN eventos e ON l.evento_id = e.id 
                WHERE l.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $lead = $stmt->fetch();
        
        if (!$lead) {
            $this->session->setFlash('error', 'Lead no encontrado');
            Router::redirect('/leads');
        }
        
        $this->view('lead/show', [
            'title' => 'Detalle de Lead - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'lead' => $lead
        ]);
    }
    
    /**
     * Actualiza estado de lead
     */
    public function updateStatus($id) {
        $this->requireAuth();
        $this->requirePermission('leads.editar');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $estado = $this->post('estado');
        
        $leadModel = $this->model('Lead');
        if ($leadModel->updateStatus($id, $estado)) {
            $this->audit('lead_estado', 'Estado de lead actualizado', ['lead_id' => $id, 'estado' => $estado]);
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
