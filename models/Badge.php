<?php
/**
 * Modelo Badge
 * Gestión de credenciales/badges
 */

class Badge extends Model {
    protected $table = 'badges';
    protected $primaryKey = 'id';
    protected $fillable = [
        'visitante_id', 'evento_id', 'registro_id', 'tipo_badge',
        'plantilla_id', 'ruta_imagen', 'fecha_impresion', 'impreso_por',
        'estado', 'codigo_acceso', 'datos_personalizados'
    ];
    
    /**
     * Obtiene badges por evento
     */
    public function getByEvent($eventoId, $page = 1, $itemsPerPage = null) {
        $sql = "SELECT b.*, v.nombre, v.apellido, v.empresa, e.nombre as evento_nombre 
                FROM {$this->table} b 
                INNER JOIN visitantes v ON b.visitante_id = v.id 
                INNER JOIN eventos e ON b.evento_id = e.id 
                WHERE b.evento_id = :evento_id 
                ORDER BY b.fecha_creacion DESC";
        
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
     * Obtiene badge por visitante y evento
     */
    public function findByVisitorAndEvent($visitanteId, $eventoId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE visitante_id = :visitante_id AND evento_id = :evento_id 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'visitante_id' => $visitanteId,
            'evento_id' => $eventoId
        ]);
        return $stmt->fetch();
    }
    
    /**
     * Genera badge para un registro
     */
    public function generateForRegistration($registroId, $visitanteId, $eventoId, $tipo = 'estandar') {
        // Verificar si ya existe
        $existing = $this->findByVisitorAndEvent($visitanteId, $eventoId);
        if ($existing) {
            return $existing;
        }
        
        // Generar código de acceso
        $codigoAcceso = $this->generateAccessCode();
        
        // Crear badge
        return $this->create([
            'visitante_id' => $visitanteId,
            'evento_id' => $eventoId,
            'registro_id' => $registroId,
            'tipo_badge' => $tipo,
            'codigo_acceso' => $codigoAcceso,
            'estado' => 'pendiente'
        ]);
    }
    
    /**
     * Marca badge como impreso
     */
    public function markAsPrinted($badgeId, $userId) {
        return $this->update($badgeId, [
            'fecha_impresion' => date('Y-m-d H:i:s'),
            'impreso_por' => $userId,
            'estado' => 'impreso'
        ]);
    }
    
    /**
     * Genera código de acceso único
     */
    private function generateAccessCode() {
        do {
            $code = strtoupper(substr(md5(uniqid()), 0, 8));
        } while ($this->exists(['codigo_acceso' => $code]));
        
        return $code;
    }
}
