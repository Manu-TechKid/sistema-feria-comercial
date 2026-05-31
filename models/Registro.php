<?php
/**
 * Modelo Registro
 * Gestión de registros de visitantes en eventos
 */

class Registro extends Model {
    protected $table = 'registros';
    protected $primaryKey = 'id';
    protected $fillable = [
        'visitante_id', 'evento_id', 'codigo_registro', 'tipo_registro',
        'estado', 'confirmado_por', 'notas', 'campos_personalizados'
    ];
    
    /**
     * Obtiene registros por evento
     */
    public function getByEvent($eventoId, $page = 1, $itemsPerPage = null) {
        return $this->paginate($page, $itemsPerPage, ['evento_id' => $eventoId], ['evento_id' => $eventoId], 'fecha_registro DESC');
    }
    
    /**
     * Obtiene registros por visitante
     */
    public function getByVisitor($visitanteId) {
        $sql = "SELECT r.*, e.nombre as evento_nombre, e.fecha_inicio, e.fecha_fin 
                FROM {$this->table} r 
                INNER JOIN eventos e ON r.evento_id = e.id 
                WHERE r.visitante_id = :visitante_id 
                ORDER BY r.fecha_registro DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['visitante_id' => $visitanteId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Busca registro por código
     */
    public function findByCode($codigo) {
        $sql = "SELECT r.*, v.nombre, v.apellido, v.email, v.empresa, e.nombre as evento_nombre 
                FROM {$this->table} r 
                INNER JOIN visitantes v ON r.visitante_id = v.id 
                INNER JOIN eventos e ON r.evento_id = e.id 
                WHERE r.codigo_registro = :codigo LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['codigo' => $codigo]);
        return $stmt->fetch();
    }
    
    /**
     * Obtiene estadísticas de registro por evento
     */
    public function getStatsByEvent($eventoId) {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN estado = 'confirmado' THEN 1 ELSE 0 END) as confirmados,
                SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                SUM(CASE WHEN tipo_registro = 'online' THEN 1 ELSE 0 END) as online,
                SUM(CASE WHEN tipo_registro = 'admin' THEN 1 ELSE 0 END) as admin,
                SUM(CASE WHEN tipo_registro = 'walkin' THEN 1 ELSE 0 END) as walkin
                FROM {$this->table} 
                WHERE evento_id = :evento_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $eventoId]);
        return $stmt->fetch();
    }
    
    /**
     * Aprueba un registro
     */
    public function approve($registroId, $userId) {
        return $this->update($registroId, [
            'estado' => 'confirmado',
            'confirmado_por' => $userId
        ]);
    }
    
    /**
     * Cancela un registro
     */
    public function cancel($registroId) {
        return $this->update($registroId, ['estado' => 'cancelado']);
    }
}
