<?php
/**
 * Modelo Reunion
 * Gestión de reuniones/citas
 */

class Reunion extends Model {
    protected $table = 'reuniones';
    protected $primaryKey = 'id';
    protected $fillable = [
        'visitante_id', 'expositor_id', 'evento_id', 'fecha_hora',
        'duracion', 'estado', 'notas', 'ubicacion', 'creado_por'
    ];
    
    /**
     * Obtiene reuniones por evento
     */
    public function getByEvent($eventoId, $page = 1, $itemsPerPage = null) {
        $sql = "SELECT r.*, v.nombre, v.apellido, v.email, ex.nombre as expositor_nombre 
                FROM {$this->table} r 
                INNER JOIN visitantes v ON r.visitante_id = v.id 
                LEFT JOIN expositores ex ON r.expositor_id = ex.id 
                WHERE r.evento_id = :evento_id 
                ORDER BY r.fecha_hora ASC";
        
        if ($itemsPerPage === null) {
            $itemsPerPage = ITEMS_PER_PAGE;
        }
        
        $offset = ($page - 1) * $itemsPerPage;
        $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $eventoId]);
        $data = $stmt->fetchAll();
        
        // Contar total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE evento_id = :evento_id";
        $stmt = $this->db->prepare($countSql);
        $stmt->execute(['evento_id' => $eventoId]);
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
    
    /**
     * Obtiene reuniones por expositor
     */
    public function getByExhibitor($expositorId, $page = 1, $itemsPerPage = null) {
        $sql = "SELECT r.*, v.nombre, v.apellido, v.email, e.nombre as evento_nombre 
                FROM {$this->table} r 
                INNER JOIN visitantes v ON r.visitante_id = v.id 
                INNER JOIN eventos e ON r.evento_id = e.id 
                WHERE r.expositor_id = :expositor_id 
                ORDER BY r.fecha_hora ASC";
        
        if ($itemsPerPage === null) {
            $itemsPerPage = ITEMS_PER_PAGE;
        }
        
        $offset = ($page - 1) * $itemsPerPage;
        $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['expositor_id' => $expositorId]);
        $data = $stmt->fetchAll();
        
        // Contar total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE expositor_id = :expositor_id";
        $stmt = $this->db->prepare($countSql);
        $stmt->execute(['expositor_id' => $expositorId]);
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
    
    /**
     * Obtiene reuniones por visitante
     */
    public function getByVisitor($visitanteId) {
        $sql = "SELECT r.*, ex.nombre as expositor_nombre, e.nombre as evento_nombre 
                FROM {$this->table} r 
                LEFT JOIN expositores ex ON r.expositor_id = ex.id 
                INNER JOIN eventos e ON r.evento_id = e.id 
                WHERE r.visitante_id = :visitante_id 
                ORDER BY r.fecha_hora ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['visitante_id' => $visitanteId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene reuniones próximas
     */
    public function getUpcoming($limit = 10) {
        $sql = "SELECT r.*, v.nombre, v.apellido, ex.nombre as expositor_nombre, e.nombre as evento_nombre 
                FROM {$this->table} r 
                INNER JOIN visitantes v ON r.visitante_id = v.id 
                LEFT JOIN expositores ex ON r.expositor_id = ex.id 
                INNER JOIN eventos e ON r.evento_id = e.id 
                WHERE r.fecha_hora >= NOW() AND r.estado = 'programada'
                ORDER BY r.fecha_hora ASC 
                LIMIT {$limit}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Verifica disponibilidad de horario
     */
    public function checkAvailability($fechaHora, $duracion, $expositorId = null) {
        $inicio = date('Y-m-d H:i:s', strtotime($fechaHora));
        $fin = date('Y-m-d H:i:s', strtotime($fechaHora . ' +' . $duracion . ' minutes'));
        
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE fecha_hora < :fin AND DATE_ADD(fecha_hora, INTERVAL duracion MINUTE) > :inicio";
        
        $params = ['inicio' => $inicio, 'fin' => $fin];
        
        if ($expositorId) {
            $sql .= " AND expositor_id = :expositor_id";
            $params['expositor_id'] = $expositorId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result['count'] == 0;
    }
    
    /**
     * Actualiza estado de reunión
     */
    public function updateStatus($reunionId, $estado) {
        return $this->update($reunionId, ['estado' => $estado]);
    }
}
