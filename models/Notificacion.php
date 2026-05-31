<?php
/**
 * Modelo Notificacion
 * Gestión de notificaciones
 */

class Notificacion extends Model {
    protected $table = 'notificaciones';
    protected $primaryKey = 'id';
    protected $fillable = [
        'usuario_id', 'tipo', 'titulo', 'mensaje', 'datos',
        'leida', 'fecha_envio'
    ];
    
    /**
     * Obtiene notificaciones de un usuario
     */
    public function getByUser($userId, $limit = 10) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE usuario_id = :usuario_id 
                ORDER BY fecha_envio DESC 
                LIMIT {$limit}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['usuario_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene notificaciones no leídas
     */
    public function getUnread($userId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE usuario_id = :usuario_id AND leida = 0 
                ORDER BY fecha_envio DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['usuario_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Marca notificación como leída
     */
    public function markAsRead($notificacionId) {
        return $this->update($notificacionId, ['leida' => 1]);
    }
    
    /**
     * Marca todas las notificaciones de un usuario como leídas
     */
    public function markAllAsRead($userId) {
        $sql = "UPDATE {$this->table} SET leida = 1 WHERE usuario_id = :usuario_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['usuario_id' => $userId]);
    }
    
    /**
     * Crea notificación
     */
    public function createNotification($userId, $tipo, $titulo, $mensaje, $datos = null) {
        return $this->create([
            'usuario_id' => $userId,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'datos' => $datos ? json_encode($datos) : null,
            'leida' => 0,
            'fecha_envio' => date('Y-m-d H:i:s')
        ]);
    }
}
