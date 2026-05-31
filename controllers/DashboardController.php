<?php
/**
 * Controlador Dashboard
 * Panel principal de control
 */

class DashboardController extends Controller {
    
    /**
     * Muestra el dashboard principal
     */
    public function index() {
        $this->requireAuth();
        
        // Obtener estadísticas
        $stats = $this->getDashboardStats();
        
        // Obtener eventos activos
        $eventoModel = $this->model('Evento');
        $eventosActivos = $eventoModel->getActiveEvents(5);
        
        // Obtener registros recientes
        $visitanteModel = $this->model('Visitante');
        $registrosRecientes = $visitanteModel->getRecentRegistrations(10);
        
        // Obtener actividad reciente
        $actividadReciente = $this->getRecentActivity(10);
        
        $this->view('dashboard/index', [
            'title' => 'Dashboard - ' . SITE_NAME,
            'user' => [
                'id' => $this->session->getUserId(),
                'nombre' => $this->session->get('user_nombre'),
                'apellido' => $this->session->get('user_apellido'),
                'email' => $this->session->get('user_email'),
                'rol' => $this->session->get('user_rol'),
                'foto' => $this->session->get('user_foto')
            ],
            'stats' => $stats,
            'eventos_activos' => $eventosActivos,
            'registros_recientes' => $registrosRecientes,
            'actividad_reciente' => $actividadReciente
        ]);
    }
    
    /**
     * Obtiene estadísticas del dashboard
     */
    private function getDashboardStats() {
        $stats = [];
        
        // Total de visitantes
        $sql = "SELECT COUNT(*) as total FROM visitantes";
        $stmt = $this->db->query($sql);
        $stats['total_visitantes'] = $stmt->fetch()['total'];
        
        // Visitantes registrados hoy
        $sql = "SELECT COUNT(*) as total FROM visitantes WHERE DATE(fecha_creacion) = CURDATE()";
        $stmt = $this->db->query($sql);
        $stats['visitantes_hoy'] = $stmt->fetch()['total'];
        
        // Visitantes con check-in hoy
        $sql = "SELECT COUNT(*) as total FROM asistencia WHERE DATE(fecha_hora_entrada) = CURDATE()";
        $stmt = $this->db->query($sql);
        $stats['checkin_hoy'] = $stmt->fetch()['total'];
        
        // Eventos activos
        $sql = "SELECT COUNT(*) as total FROM eventos WHERE estado = 'activo' AND fecha_inicio <= NOW() AND fecha_fin >= NOW()";
        $stmt = $this->db->query($sql);
        $stats['eventos_activos'] = $stmt->fetch()['total'];
        
        // Total de expositores
        $sql = "SELECT COUNT(*) as total FROM expositores WHERE estado = 'activo'";
        $stmt = $this->db->query($sql);
        $stats['total_expositores'] = $stmt->fetch()['total'];
        
        // Leads generados este mes
        $sql = "SELECT COUNT(*) as total FROM leads WHERE MONTH(fecha_captura) = MONTH(CURDATE()) AND YEAR(fecha_captura) = YEAR(CURDATE())";
        $stmt = $this->db->query($sql);
        $stats['leads_mes'] = $stmt->fetch()['total'];
        
        // Usuarios activos
        $sql = "SELECT COUNT(*) as total FROM usuarios WHERE activo = 1";
        $stmt = $this->db->query($sql);
        $stats['usuarios_activos'] = $stmt->fetch()['total'];
        
        return $stats;
    }
    
    /**
     * Obtiene actividad reciente
     */
    private function getRecentActivity($limit = 10) {
        $sql = "SELECT a.*, u.nombre, u.apellido FROM auditoria a 
                LEFT JOIN usuarios u ON a.usuario_id = u.id 
                ORDER BY a.fecha_creacion DESC LIMIT {$limit}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene datos para gráficos
     */
    public function getChartData() {
        $this->requireAuth();
        
        $type = $this->get('type', 'visitors');
        
        switch ($type) {
            case 'visitors':
                $data = $this->getVisitorChartData();
                break;
            case 'checkins':
                $data = $this->getCheckInChartData();
                break;
            case 'leads':
                $data = $this->getLeadsChartData();
                break;
            default:
                $data = $this->getVisitorChartData();
        }
        
        $this->json($data);
    }
    
    /**
     * Obtiene datos de visitantes para gráfico
     */
    private function getVisitorChartData() {
        $sql = "SELECT DATE(fecha_creacion) as fecha, COUNT(*) as total 
                FROM visitantes 
                WHERE fecha_creacion >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                GROUP BY DATE(fecha_creacion) 
                ORDER BY fecha ASC";
        $stmt = $this->db->query($sql);
        $data = $stmt->fetchAll();
        
        $labels = [];
        $values = [];
        
        foreach ($data as $row) {
            $labels[] = date('d/m', strtotime($row['fecha']));
            $values[] = $row['total'];
        }
        
        return [
            'labels' => $labels,
            'values' => $values
        ];
    }
    
    /**
     * Obtiene datos de check-in para gráfico
     */
    private function getCheckInChartData() {
        $sql = "SELECT DATE(fecha_hora_entrada) as fecha, COUNT(*) as total 
                FROM asistencia 
                WHERE fecha_hora_entrada >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                GROUP BY DATE(fecha_hora_entrada) 
                ORDER BY fecha ASC";
        $stmt = $this->db->query($sql);
        $data = $stmt->fetchAll();
        
        $labels = [];
        $values = [];
        
        foreach ($data as $row) {
            $labels[] = date('d/m', strtotime($row['fecha']));
            $values[] = $row['total'];
        }
        
        return [
            'labels' => $labels,
            'values' => $values
        ];
    }
    
    /**
     * Obtiene datos de leads para gráfico
     */
    private function getLeadsChartData() {
        $sql = "SELECT DATE(fecha_captura) as fecha, COUNT(*) as total 
                FROM leads 
                WHERE fecha_captura >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                GROUP BY DATE(fecha_captura) 
                ORDER BY fecha ASC";
        $stmt = $this->db->query($sql);
        $data = $stmt->fetchAll();
        
        $labels = [];
        $values = [];
        
        foreach ($data as $row) {
            $labels[] = date('d/m', strtotime($row['fecha']));
            $values[] = $row['total'];
        }
        
        return [
            'labels' => $labels,
            'values' => $values
        ];
    }
}
