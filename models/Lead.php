<?php
/**
 * Modelo Lead
 * Gestión de leads
 */

class Lead extends Model {
    protected $table = 'leads';
    protected $primaryKey = 'id';
    protected $fillable = [
        'visitante_id', 'expositor_id', 'evento_id', 'tipo_interes',
        'prioridad', 'notas', 'estado', 'fecha_seguimiento', 'capturado_por'
    ];
    
    /**
     * Obtiene leads por expositor
     */
    public function getByExhibitor($expositorId, $page = 1, $itemsPerPage = null) {
        $sql = "SELECT l.*, v.nombre, v.apellido, v.email, v.empresa, e.nombre as evento_nombre 
                FROM {$this->table} l 
                INNER JOIN visitantes v ON l.visitante_id = v.id 
                INNER JOIN eventos e ON l.evento_id = e.id 
                WHERE l.expositor_id = :expositor_id 
                ORDER BY l.fecha_captura DESC";
        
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
     * Obtiene leads por evento
     */
    public function getByEvent($eventoId, $page = 1, $itemsPerPage = null) {
        $sql = "SELECT l.*, v.nombre, v.apellido, v.email, v.empresa, ex.nombre as expositor_nombre 
                FROM {$this->table} l 
                INNER JOIN visitantes v ON l.visitante_id = v.id 
                LEFT JOIN expositores ex ON l.expositor_id = ex.id 
                WHERE l.evento_id = :evento_id 
                ORDER BY l.fecha_captura DESC";
        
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
     * Obtiene leads por visitante
     */
    public function getByVisitor($visitanteId) {
        $sql = "SELECT l.*, ex.nombre as expositor_nombre, e.nombre as evento_nombre 
                FROM {$this->table} l 
                LEFT JOIN expositores ex ON l.expositor_id = ex.id 
                INNER JOIN eventos e ON l.evento_id = e.id 
                WHERE l.visitante_id = :visitante_id 
                ORDER BY l.fecha_captura DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['visitante_id' => $visitanteId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene estadísticas de leads por evento
     */
    public function getStatsByEvent($eventoId) {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN prioridad = 'alta' THEN 1 ELSE 0 END) as alta,
                SUM(CASE WHEN prioridad = 'media' THEN 1 ELSE 0 END) as media,
                SUM(CASE WHEN prioridad = 'baja' THEN 1 ELSE 0 END) as baja,
                SUM(CASE WHEN estado = 'nuevo' THEN 1 ELSE 0 END) as nuevos,
                SUM(CASE WHEN estado = 'contactado' THEN 1 ELSE 0 END) as contactados,
                SUM(CASE WHEN estado = 'convertido' THEN 1 ELSE 0 END) as convertidos
                FROM {$this->table} 
                WHERE evento_id = :evento_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $eventoId]);
        return $stmt->fetch();
    }
    
    /**
     * Actualiza estado de lead
     */
    public function updateStatus($leadId, $estado) {
        return $this->update($leadId, ['estado' => $estado]);
    }
    
    /**
     * Actualiza fecha de seguimiento
     */
    public function updateFollowUp($leadId, $fecha) {
        return $this->update($leadId, ['fecha_seguimiento' => $fecha]);
    }
}
