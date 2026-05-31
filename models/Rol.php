<?php
/**
 * Modelo Rol
 * Gestión de roles del sistema
 */

class Rol extends Model {
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $fillable = ['nombre', 'descripcion', 'nivel_acceso', 'activo'];
    
    /**
     * Obtiene todos los roles activos
     */
    public function getActiveRoles() {
        $sql = "SELECT * FROM {$this->table} WHERE activo = 1 ORDER BY nivel_acceso DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene permisos de un rol
     */
    public function getPermissions($roleId) {
        $sql = "SELECT p.* FROM permisos p 
                INNER JOIN roles_permisos rp ON p.id = rp.permiso_id 
                WHERE rp.rol_id = :rol_id ORDER BY p.modulo, p.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['rol_id' => $roleId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Asigna permisos a un rol
     */
    public function assignPermissions($roleId, $permissionIds) {
        try {
            $this->beginTransaction();
            
            // Eliminar permisos existentes
            $sql = "DELETE FROM roles_permisos WHERE rol_id = :rol_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['rol_id' => $roleId]);
            
            // Asignar nuevos permisos
            foreach ($permissionIds as $permissionId) {
                $sql = "INSERT INTO roles_permisos (rol_id, permiso_id) VALUES (:rol_id, :permiso_id)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    'rol_id' => $roleId,
                    'permiso_id' => $permissionId
                ]);
            }
            
            $this->commit();
            return true;
        } catch (Exception $e) {
            $this->rollback();
            return false;
        }
    }
    
    /**
     * Verifica si un rol tiene un permiso específico
     */
    public function hasPermission($roleId, $permissionName) {
        $sql = "SELECT COUNT(*) as count FROM roles_permisos rp 
                INNER JOIN permisos p ON rp.permiso_id = p.id 
                WHERE rp.rol_id = :rol_id AND p.nombre = :permission_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'rol_id' => $roleId,
            'permission_name' => $permissionName
        ]);
        $result = $stmt->fetch();
        
        return $result['count'] > 0;
    }
    
    /**
     * Obtiene todos los permisos disponibles
     */
    public function getAllPermissions() {
        $sql = "SELECT * FROM permisos ORDER BY modulo, nombre";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene permisos agrupados por módulo
     */
    public function getPermissionsByModule() {
        $sql = "SELECT * FROM permisos ORDER BY modulo, nombre";
        $stmt = $this->db->query($sql);
        $permissions = $stmt->fetchAll();
        
        $grouped = [];
        foreach ($permissions as $permission) {
            $grouped[$permission['modulo']][] = $permission;
        }
        
        return $grouped;
    }
}
