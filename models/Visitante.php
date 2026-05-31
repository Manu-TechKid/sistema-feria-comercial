<?php
/**
 * Modelo Visitante
 * Gestión de visitantes
 */

class Visitante extends Model {
    protected $table = 'visitantes';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre', 'apellido', 'empresa', 'cargo', 'email', 'telefono',
        'pais', 'estado', 'ciudad', 'direccion', 'codigo_postal',
        'industria', 'sitio_web', 'tipo_visitante', 'foto', 'notas',
        'intereses', 'fuente_registro', 'aprobado', 'fecha_nacimiento', 'genero'
    ];
    
    /**
     * Busca visitante por email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    /**
     * Obtiene registros recientes
     */
    public function getRecentRegistrations($limit = 10) {
        $sql = "SELECT v.*, r.evento_id, r.estado as estado_registro, r.fecha_registro 
                FROM {$this->table} v 
                INNER JOIN registros r ON v.id = r.visitante_id 
                ORDER BY r.fecha_registro DESC 
                LIMIT {$limit}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene historial de eventos de un visitante
     */
    public function getEventHistory($visitanteId) {
        $sql = "SELECT r.*, e.nombre as evento_nombre, e.fecha_inicio, e.fecha_fin 
                FROM registros r 
                INNER JOIN eventos e ON r.evento_id = e.id 
                WHERE r.visitante_id = :visitante_id 
                ORDER BY r.fecha_registro DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['visitante_id' => $visitanteId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene estadísticas de asistencia de un visitante
     */
    public function getAttendanceStats($visitanteId) {
        $sql = "SELECT COUNT(*) as total_eventos,
                SUM(CASE WHEN a.fecha_hora_entrada IS NOT NULL THEN 1 ELSE 0 END) as asistencias
                FROM registros r 
                LEFT JOIN asistencia a ON r.id = a.registro_id 
                WHERE r.visitante_id = :visitante_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['visitante_id' => $visitanteId]);
        return $stmt->fetch();
    }
    
    /**
     * Busca visitantes
     */
    public function search($query, $page = 1, $itemsPerPage = null) {
        $search = "%{$query}%";
        
        if ($itemsPerPage === null) {
            $itemsPerPage = ITEMS_PER_PAGE;
        }
        
        $offset = ($page - 1) * $itemsPerPage;
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE nombre LIKE :query OR apellido LIKE :query OR email LIKE :query OR empresa LIKE :query
                ORDER BY fecha_creacion DESC 
                LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['query' => $search]);
        $data = $stmt->fetchAll();
        
        // Contar total
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE nombre LIKE :query OR apellido LIKE :query OR email LIKE :query OR empresa LIKE :query";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['query' => $search]);
        $total = $stmt->fetch()['total'];
        
        $totalPages = ceil($total / $itemsPerPage);
        
        return [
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
    
    /**
     * Obtiene visitantes por tipo
     */
    public function getByType($tipo, $page = 1, $itemsPerPage = null) {
        return $this->paginate($page, $itemsPerPage, ['tipo_visitante' => $tipo], ['tipo_visitante' => $tipo], 'fecha_creacion DESC');
    }
    
    /**
     * Obtiene visitantes por industria
     */
    public function getByIndustry($industria, $page = 1, $itemsPerPage = null) {
        return $this->paginate($page, $itemsPerPage, ['industria' => $industria], ['industria' => $industria], 'fecha_creacion DESC');
    }
}
