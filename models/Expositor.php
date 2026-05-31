<?php
/**
 * Modelo Expositor
 * Gestión de expositores
 */

class Expositor extends Model {
    protected $table = 'expositores';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre', 'descripcion', 'logo', 'sitio_web', 'email_contacto',
        'telefono_contacto', 'pais', 'estado', 'ciudad', 'industria',
        'tamano_empresa', 'estado', 'creado_por'
    ];
    
    /**
     * Obtiene expositores activos
     */
    public function getActive() {
        $sql = "SELECT * FROM {$this->table} WHERE estado = 'activo' ORDER BY nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene expositores por evento
     */
    public function getByEvent($eventoId) {
        $sql = "SELECT e.*, s.numero_stand, s.ubicacion 
                FROM {$this->table} e 
                INNER JOIN stands s ON e.id = s.expositor_id 
                WHERE s.evento_id = :evento_id 
                ORDER BY e.nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $eventoId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene stands de un expositor
     */
    public function getStands($expositorId) {
        $sql = "SELECT s.*, e.nombre as evento_nombre 
                FROM stands s 
                INNER JOIN eventos e ON s.evento_id = e.id 
                WHERE s.expositor_id = :expositor_id 
                ORDER BY e.fecha_inicio DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['expositor_id' => $expositorId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene estadísticas de un expositor
     */
    public function getStats($expositorId) {
        $sql = "SELECT 
                (SELECT COUNT(*) FROM stands WHERE expositor_id = :expositor_id) as total_stands,
                (SELECT COUNT(*) FROM leads WHERE expositor_id = :expositor_id) as total_leads,
                (SELECT COUNT(*) FROM reuniones WHERE expositor_id = :expositor_id) as total_reuniones";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['expositor_id' => $expositorId]);
        return $stmt->fetch();
    }
    
    /**
     * Busca expositores
     */
    public function search($query, $page = 1, $itemsPerPage = null) {
        $search = "%{$query}%";
        
        if ($itemsPerPage === null) {
            $itemsPerPage = ITEMS_PER_PAGE;
        }
        
        $offset = ($page - 1) * $itemsPerPage;
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE nombre LIKE :query OR descripcion LIKE :query OR industria LIKE :query
                ORDER BY nombre ASC 
                LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['query' => $search]);
        $data = $stmt->fetchAll();
        
        // Contar total
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE nombre LIKE :query OR descripcion LIKE :query OR industria LIKE :query";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['query' => $search]);
        $total = $stmt->fetchColumn();
        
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
}
