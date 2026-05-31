<?php
/**
 * Modelo PlantillaBadge
 * Gestión de plantillas de badges
 */

class PlantillaBadge extends Model {
    protected $table = 'plantillas_badges';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre', 'descripcion', 'tipo', 'ruta_imagen', 'configuracion',
        'activo', 'creado_por'
    ];
    
    /**
     * Obtiene plantillas activas
     */
    public function getActive() {
        $sql = "SELECT * FROM {$this->table} WHERE activo = 1 ORDER BY nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene plantillas por tipo
     */
    public function getByType($tipo) {
        $sql = "SELECT * FROM {$this->table} WHERE tipo = :tipo AND activo = 1 ORDER BY nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['tipo' => $tipo]);
        return $stmt->fetchAll();
    }
}
