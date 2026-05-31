<?php
/**
 * Modelo Stand
 * Gestión de stands
 */

class Stand extends Model {
    protected $table = 'stands';
    protected $primaryKey = 'id';
    protected $fillable = [
        'evento_id', 'expositor_id', 'numero_stand', 'ubicacion',
        'tamano', 'tipo', 'precio', 'estado', 'notas'
    ];
    
    /**
     * Obtiene stands por evento
     */
    public function getByEvent($eventoId) {
        $sql = "SELECT s.*, e.nombre as expositor_nombre, e.logo as expositor_logo 
                FROM {$this->table} s 
                LEFT JOIN expositores e ON s.expositor_id = e.id 
                WHERE s.evento_id = :evento_id 
                ORDER BY s.numero_stand ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $eventoId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene stands disponibles
     */
    public function getAvailable($eventoId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE evento_id = :evento_id AND expositor_id IS NULL 
                ORDER BY numero_stand ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $eventoId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Asigna stand a expositor
     */
    public function assignToExpositor($standId, $expositorId) {
        return $this->update($standId, [
            'expositor_id' => $expositorId,
            'estado' => 'ocupado'
        ]);
    }
    
    /**
     * Libera stand
     */
    public function release($standId) {
        return $this->update($standId, [
            'expositor_id' => null,
            'estado' => 'disponible'
        ]);
    }
}
