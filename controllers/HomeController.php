<?php
/**
 * Controlador Home
 * Página principal pública
 */

class HomeController extends Controller {
    
    /**
     * Muestra la página de inicio
     */
    public function index() {
        // Obtener eventos activos y próximos
        $eventoModel = $this->model('Evento');
        $eventosActivos = $eventoModel->getActiveEvents(3);
        $eventosProximos = $eventoModel->getUpcomingEvents(3);
        
        // Obtener estadísticas públicas
        $stats = $this->getPublicStats();
        
        $this->view('home/index', [
            'title' => 'Bienvenido - ' . SITE_NAME,
            'eventos_activos' => $eventosActivos,
            'eventos_proximos' => $eventosProximos,
            'stats' => $stats
        ]);
    }
    
    /**
     * Obtiene estadísticas públicas
     */
    private function getPublicStats() {
        $stats = [];
        
        // Total de eventos
        $sql = "SELECT COUNT(*) as total FROM eventos WHERE estado = 'activo'";
        $stmt = $this->db->query($sql);
        $stats['total_eventos'] = $stmt->fetch()['total'];
        
        // Total de visitantes
        $sql = "SELECT COUNT(*) as total FROM visitantes";
        $stmt = $this->db->query($sql);
        $stats['total_visitantes'] = $stmt->fetch()['total'];
        
        // Total de expositores
        $sql = "SELECT COUNT(*) as total FROM expositores WHERE estado = 'activo'";
        $stmt = $this->db->query($sql);
        $stats['total_expositores'] = $stmt->fetch()['total'];
        
        return $stats;
    }
}
