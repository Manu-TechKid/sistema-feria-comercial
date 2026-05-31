<?php
/**
 * Controlador Badge
 * Gestión de credenciales/badges
 */

class BadgeController extends Controller {
    
    /**
     * Muestra lista de badges
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('badges.ver');
        
        $page = $this->get('page', 1);
        $eventoId = $this->get('evento', '');
        
        $badgeModel = $this->model('Badge');
        
        if ($eventoId) {
            $result = $badgeModel->getByEvent($eventoId, $page);
        } else {
            // Obtener todos los badges
            $sql = "SELECT b.*, v.nombre, v.apellido, v.empresa, e.nombre as evento_nombre 
                    FROM badges b 
                    INNER JOIN visitantes v ON b.visitante_id = v.id 
                    INNER JOIN eventos e ON b.evento_id = e.id 
                    ORDER BY b.fecha_creacion DESC";
            
            $itemsPerPage = ITEMS_PER_PAGE;
            $offset = ($page - 1) * $itemsPerPage;
            $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
            
            $stmt = $this->db->query($sql);
            $data = $stmt->fetchAll();
            
            // Contar total
            $countSql = "SELECT COUNT(*) FROM badges";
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
        
        $this->view('badge/index', [
            'title' => 'Badges - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'badges' => $result['data'],
            'pagination' => $result['pagination'],
            'evento' => $eventoId,
            'eventos' => $eventos
        ]);
    }
    
    /**
     * Genera badge para un registro
     */
    public function generate($registroId) {
        $this->requireAuth();
        $this->requirePermission('badges.crear');
        
        $registroModel = $this->model('Registro');
        $registro = $registroModel->find($registroId);
        
        if (!$registro) {
            $this->error('Registro no encontrado');
        }
        
        $badgeModel = $this->model('Badge');
        $badge = $badgeModel->generateForRegistration(
            $registroId,
            $registro['visitante_id'],
            $registro['evento_id'],
            'estandar'
        );
        
        if ($badge) {
            $this->audit('badge_generar', 'Badge generado', ['badge_id' => $badge['id'], 'registro_id' => $registroId]);
            $this->success(['badge_id' => $badge['id']], 'Badge generado exitosamente');
        }
        
        $this->error('Error al generar badge');
    }
    
    /**
     * Imprime badge
     */
    public function print($badgeId) {
        $this->requireAuth();
        $this->requirePermission('badges.imprimir');
        
        $badgeModel = $this->model('Badge');
        $badge = $badgeModel->find($badgeId);
        
        if (!$badge) {
            $this->error('Badge no encontrado');
        }
        
        // Marcar como impreso
        $badgeModel->markAsPrinted($badgeId, $this->session->getUserId());
        
        // Obtener datos del visitante y evento
        $visitanteModel = $this->model('Visitante');
        $visitante = $visitanteModel->find($badge['visitante_id']);
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($badge['evento_id']);
        
        $this->view('badge/print', [
            'badge' => $badge,
            'visitante' => $visitante,
            'evento' => $evento
        ]);
    }
    
    /**
     * Imprime badge en lote
     */
    public function printBatch() {
        $this->requireAuth();
        $this->requirePermission('badges.imprimir');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $badgeIds = $this->post('badge_ids', []);
        
        if (empty($badgeIds)) {
            $this->error('No se seleccionaron badges');
        }
        
        $badgeModel = $this->model('Badge');
        $badges = [];
        
        foreach ($badgeIds as $badgeId) {
            $badge = $badgeModel->find($badgeId);
            if ($badge) {
                $badgeModel->markAsPrinted($badgeId, $this->session->getUserId());
                
                $visitanteModel = $this->model('Visitante');
                $visitante = $visitanteModel->find($badge['visitante_id']);
                
                $eventoModel = $this->model('Evento');
                $evento = $eventoModel->find($badge['evento_id']);
                
                $badges[] = [
                    'badge' => $badge,
                    'visitante' => $visitante,
                    'evento' => $evento
                ];
            }
        }
        
        $this->view('badge/print-batch', [
            'badges' => $badges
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
