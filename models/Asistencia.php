<?php
/**
 * Modelo Asistencia
 * Gestión de check-in/check-out de visitantes
 */

class Asistencia extends Model {
    protected $table = 'asistencia';
    protected $primaryKey = 'id';
    protected $fillable = [
        'registro_id', 'evento_id', 'visitante_id', 'fecha_hora_entrada',
        'fecha_hora_salida', 'registrado_por', 'notas'
    ];
    
    /**
     * Busca asistencia por registro
     */
    public function findByRegistration($registroId) {
        $sql = "SELECT * FROM {$this->table} WHERE registro_id = :registro_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['registro_id' => $registroId]);
        return $stmt->fetch();
    }
    
    /**
     * Obtiene asistencias por evento
     */
    public function getByEvent($eventoId, $page = 1, $itemsPerPage = null) {
        $sql = "SELECT a.*, v.nombre, v.apellido, v.email, v.empresa 
                FROM {$this->table} a 
                INNER JOIN visitantes v ON a.visitante_id = v.id 
                WHERE a.evento_id = :evento_id 
                ORDER BY a.fecha_hora_entrada DESC";
        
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
     * Obtiene asistencias por visitante
     */
    public function getByVisitor($visitanteId) {
        $sql = "SELECT a.*, e.nombre as evento_nombre, e.fecha_inicio 
                FROM {$this->table} a 
                INNER JOIN eventos e ON a.evento_id = e.id 
                WHERE a.visitante_id = :visitante_id 
                ORDER BY a.fecha_hora_entrada DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['visitante_id' => $visitanteId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Registra check-out
     */
    public function checkout($asistenciaId) {
        return $this->update($asistenciaId, [
            'fecha_hora_salida' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Obtiene estadísticas de asistencia por evento
     */
    public function getStatsByEvent($eventoId) {
        $sql = "SELECT 
                COUNT(*) as total_entradas,
                SUM(CASE WHEN fecha_hora_salida IS NOT NULL THEN 1 ELSE 0 END) as total_salidas,
                SUM(CASE WHEN fecha_hora_salida IS NULL THEN 1 ELSE 0 END) as dentro_evento
                FROM {$this->table} 
                WHERE evento_id = :evento_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $eventoId]);
        return $stmt->fetch();
    }
    
    /**
     * Obtiene asistencias actuales (dentro del evento)
     */
    public function getCurrentAttendees($eventoId) {
        $sql = "SELECT a.*, v.nombre, v.apellido, v.empresa 
                FROM {$this->table} a 
                INNER JOIN visitantes v ON a.visitante_id = v.id 
                WHERE a.evento_id = :evento_id AND a.fecha_hora_salida IS NULL 
                ORDER BY a.fecha_hora_entrada DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $eventoId]);
        return $stmt->fetchAll();
    }
}
