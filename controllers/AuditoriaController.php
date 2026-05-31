<?php
/**
 * Controlador Auditoria
 * Gestión de logs de auditoría
 */

class AuditoriaController extends Controller {
    
    /**
     * Muestra lista de logs de auditoría
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('auditoria.ver');
        
        $page = $this->get('page', 1);
        $usuarioId = $this->get('usuario', '');
        $modulo = $this->get('modulo', '');
        $accion = $this->get('accion', '');
        $fechaInicio = $this->get('fecha_inicio', '');
        $fechaFin = $this->get('fecha_fin', '');
        
        // Construir consulta
        $sql = "SELECT a.*, u.nombre, u.apellido, u.email 
                FROM auditoria a 
                LEFT JOIN usuarios u ON a.usuario_id = u.id 
                WHERE 1=1";
        
        $params = [];
        
        if ($usuarioId) {
            $sql .= " AND a.usuario_id = :usuario_id";
            $params['usuario_id'] = $usuarioId;
        }
        
        if ($modulo) {
            $sql .= " AND a.modulo = :modulo";
            $params['modulo'] = $modulo;
        }
        
        if ($accion) {
            $sql .= " AND a.accion LIKE :accion";
            $params['accion'] = "%{$accion}%";
        }
        
        if ($fechaInicio) {
            $sql .= " AND a.fecha_creacion >= :fecha_inicio";
            $params['fecha_inicio'] = $fechaInicio . ' 00:00:00';
        }
        
        if ($fechaFin) {
            $sql .= " AND a.fecha_creacion <= :fecha_fin";
            $params['fecha_fin'] = $fechaFin . ' 23:59:59';
        }
        
        $sql .= " ORDER BY a.fecha_creacion DESC";
        
        $itemsPerPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $itemsPerPage;
        $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // Contar total
        $countSql = "SELECT COUNT(*) FROM auditoria WHERE 1=1";
        $countParams = [];
        
        if ($usuarioId) {
            $countSql .= " AND usuario_id = :usuario_id";
            $countParams['usuario_id'] = $usuarioId;
        }
        
        if ($modulo) {
            $countSql .= " AND modulo = :modulo";
            $countParams['modulo'] = $modulo;
        }
        
        if ($accion) {
            $countSql .= " AND accion LIKE :accion";
            $countParams['accion'] = "%{$accion}%";
        }
        
        if ($fechaInicio) {
            $countSql .= " AND fecha_creacion >= :fecha_inicio";
            $countParams['fecha_inicio'] = $fechaInicio . ' 00:00:00';
        }
        
        if ($fechaFin) {
            $countSql .= " AND fecha_creacion <= :fecha_fin";
            $countParams['fecha_fin'] = $fechaFin . ' 23:59:59';
        }
        
        $stmt = $this->db->prepare($countSql);
        $stmt->execute($countParams);
        $total = $stmt->fetchColumn();
        
        $totalPages = ceil($total / $itemsPerPage);
        
        // Obtener usuarios para filtro
        $usuarioModel = $this->model('Usuario');
        $usuarios = $usuarioModel->all();
        
        $this->view('auditoria/index', [
            'title' => 'Auditoría - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'logs' => $data,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'items_per_page' => $itemsPerPage,
                'total_pages' => $totalPages,
                'has_next' => $page < $totalPages,
                'has_prev' => $page > 1
            ],
            'usuario' => $usuarioId,
            'modulo' => $modulo,
            'accion' => $accion,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'usuarios' => $usuarios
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
