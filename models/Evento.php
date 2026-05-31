<?php
/**
 * Modelo Evento
 * Gestión de eventos
 */

class Evento extends Model {
    protected $table = 'eventos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre', 'descripcion', 'categoria', 'ubicacion', 'direccion',
        'ciudad', 'estado', 'pais', 'fecha_inicio', 'fecha_fin',
        'hora_apertura', 'hora_cierre', 'capacidad_maxima', 'capacidad_actual',
        'imagen', 'logo', 'estado', 'tipo', 'url_virtual', 'codigo',
        'organizador', 'contacto_organizador', 'telefono_organizador',
        'requisitos', 'notas', 'creado_por'
    ];
    
    /**
     * Obtiene eventos activos
     */
    public function getActiveEvents($limit = null) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE estado = 'activo' AND fecha_inicio <= NOW() AND fecha_fin >= NOW()
                ORDER BY fecha_inicio ASC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
        }
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene eventos próximos
     */
    public function getUpcomingEvents($limit = null) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE estado = 'programado' AND fecha_inicio > NOW()
                ORDER BY fecha_inicio ASC";
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
        }
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene eventos con estadísticas
     */
    public function getWithStats($eventId) {
        $sql = "SELECT e.*, 
                (SELECT COUNT(*) FROM registros WHERE evento_id = e.id) as total_registros,
                (SELECT COUNT(*) FROM asistencia WHERE evento_id = e.id) as total_asistencia,
                (SELECT COUNT(*) FROM expositores ex 
                 INNER JOIN stands s ON ex.id = s.expositor_id 
                 WHERE s.evento_id = e.id) as total_expositores
                FROM {$this->table} e 
                WHERE e.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $eventId]);
        return $stmt->fetch();
    }
    
    /**
     * Actualiza capacidad actual
     */
    public function updateCapacity($eventId, $increment = 1) {
        $sql = "UPDATE {$this->table} SET capacidad_actual = capacidad_actual + :increment WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $eventId,
            'increment' => $increment
        ]);
    }
    
    /**
     * Verifica si hay capacidad disponible
     */
    public function hasCapacity($eventId) {
        $evento = $this->find($eventId);
        
        if (!$evento || $evento['capacidad_maxima'] === null) {
            return true;
        }
        
        return $evento['capacidad_actual'] < $evento['capacidad_maxima'];
    }
    
    /**
     * Clona un evento
     */
    public function cloneEvent($eventId, $newData = []) {
        $original = $this->find($eventId);
        
        if (!$original) {
            return false;
        }
        
        $cloneData = array_merge($original, $newData);
        unset($cloneData['id']);
        unset($cloneData['fecha_creacion']);
        unset($cloneData['fecha_actualizacion']);
        $cloneData['codigo'] = $this->generateUniqueCode();
        $cloneData['estado'] = 'programado';
        $cloneData['capacidad_actual'] = 0;
        
        return $this->create($cloneData);
    }
    
    /**
     * Genera código único para evento
     */
    private function generateUniqueCode() {
        do {
            $code = 'EVT-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while ($this->exists(['codigo' => $code]));
        
        return $code;
    }
    
    /**
     * Obtiene eventos por estado
     */
    public function getByStatus($status, $page = 1, $itemsPerPage = null) {
        return $this->paginate($page, $itemsPerPage, ['estado' => $status], ['estado' => $status], 'fecha_inicio DESC');
    }
    
    /**
     * Busca eventos
     */
    public function search($query, $page = 1, $itemsPerPage = null) {
        $search = "%{$query}%";
        
        if ($itemsPerPage === null) {
            $itemsPerPage = ITEMS_PER_PAGE;
        }
        
        $offset = ($page - 1) * $itemsPerPage;
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE nombre LIKE :query OR descripcion LIKE :query OR categoria LIKE :query
                ORDER BY fecha_inicio DESC 
                LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['query' => $search]);
        $data = $stmt->fetchAll();
        
        // Contar total
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE nombre LIKE :query OR descripcion LIKE :query OR categoria LIKE :query";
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
}
