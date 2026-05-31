<?php
/**
 * Modelo Usuario
 * Gestión de usuarios del sistema
 */

class Usuario extends Model {
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $fillable = [
        'rol_id', 'nombre', 'apellido', 'email', 'password',
        'telefono', 'foto', 'activo', 'email_verificado',
        'dos_factor_habilitado', 'dos_factor_secreto'
    ];
    
    /**
     * Busca usuario por email
     */
    public function findByEmail($email) {
        $sql = "SELECT u.*, r.nombre as rol_nombre FROM {$this->table} u 
                INNER JOIN roles r ON u.rol_id = r.id 
                WHERE u.email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    /**
     * Busca usuario por ID con rol y permisos
     */
    public function findByIdWithPermissions($id) {
        $sql = "SELECT u.*, r.nombre as rol_nombre FROM {$this->table} u 
                INNER JOIN roles r ON u.rol_id = r.id 
                WHERE u.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Obtener permisos del rol
            $sql = "SELECT p.nombre FROM permisos p 
                    INNER JOIN roles_permisos rp ON p.id = rp.permiso_id 
                    WHERE rp.rol_id = :rol_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['rol_id' => $user['rol_id']]);
            $permissions = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $user['permisos'] = $permissions;
        }
        
        return $user;
    }
    
    /**
     * Verifica credenciales de login
     */
    public function verifyCredentials($email, $password) {
        $user = $this->findByEmail($email);
        
        if ($user && $user['activo'] == 1) {
            if (password_verify($password, $user['password'])) {
                // Verificar si está bloqueado
                if ($user['bloqueado_hasta'] && strtotime($user['bloqueado_hasta']) > time()) {
                    return ['success' => false, 'message' => 'Cuenta bloqueada temporalmente'];
                }
                
                // Resetear intentos fallidos
                $this->resetFailedAttempts($user['id']);
                
                return ['success' => true, 'user' => $user];
            } else {
                // Incrementar intentos fallidos
                $this->incrementFailedAttempts($user['id']);
            }
        }
        
        return ['success' => false, 'message' => 'Credenciales inválidas'];
    }
    
    /**
     * Incrementa intentos fallidos
     */
    public function incrementFailedAttempts($userId) {
        $sql = "UPDATE {$this->table} SET intentos_fallidos = intentos_fallidos + 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $userId]);
        
        // Si hay más de 5 intentos, bloquear por 30 minutos
        $user = $this->find($userId);
        if ($user['intentos_fallidos'] >= 5) {
            $blockedUntil = date('Y-m-d H:i:s', time() + 1800);
            $sql = "UPDATE {$this->table} SET bloqueado_hasta = :bloqueado_hasta WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $userId, 'bloqueado_hasta' => $blockedUntil]);
        }
    }
    
    /**
     * Resetea intentos fallidos
     */
    public function resetFailedAttempts($userId) {
        $sql = "UPDATE {$this->table} SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $userId]);
    }
    
    /**
     * Actualiza último acceso
     */
    public function updateLastAccess($userId) {
        $sql = "UPDATE {$this->table} SET ultimo_acceso = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $userId]);
    }
    
    /**
     * Habilita 2FA para usuario
     */
    public function enableTwoFactor($userId, $secret) {
        $sql = "UPDATE {$this->table} SET dos_factor_habilitado = 1, dos_factor_secreto = :secret WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $userId, 'secret' => $secret]);
    }
    
    /**
     * Deshabilita 2FA para usuario
     */
    public function disableTwoFactor($userId) {
        $sql = "UPDATE {$this->table} SET dos_factor_habilitado = 0, dos_factor_secreto = NULL WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $userId]);
    }
    
    /**
     * Verifica email
     */
    public function verifyEmail($userId) {
        $sql = "UPDATE {$this->table} SET email_verificado = 1, token_verificacion = NULL WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $userId]);
    }
    
    /**
     * Genera token de verificación
     */
    public function generateVerificationToken($userId) {
        $token = bin2hex(random_bytes(32));
        $sql = "UPDATE {$this->table} SET token_verificacion = :token WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $userId, 'token' => $token]) ? $token : false;
    }
    
    /**
     * Verifica token de recuperación
     */
    public function verifyResetToken($token) {
        $sql = "SELECT rp.*, u.email FROM recuperacion_password rp 
                INNER JOIN usuarios u ON rp.usuario_id = u.id 
                WHERE rp.token = :token AND rp.utilizado = 0 AND rp.fecha_expiracion > NOW() 
                ORDER BY rp.fecha_creacion DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['token' => $token]);
        return $stmt->fetch();
    }
    
    /**
     * Crea solicitud de recuperación de contraseña
     */
    public function createPasswordReset($userId) {
        $token = bin2hex(random_bytes(32));
        $expiration = date('Y-m-d H:i:s', time() + 3600); // 1 hora
        
        $sql = "INSERT INTO recuperacion_password (usuario_id, token, fecha_expiracion, ip_address) 
                VALUES (:usuario_id, :token, :fecha_expiracion, :ip_address)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            'usuario_id' => $userId,
            'token' => $token,
            'fecha_expiracion' => $expiration,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
        ]) ? $token : false;
    }
    
    /**
     * Restablece contraseña
     */
    public function resetPassword($token, $newPassword) {
        $reset = $this->verifyResetToken($token);
        
        if (!$reset) {
            return ['success' => false, 'message' => 'Token inválido o expirado'];
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        try {
            $this->beginTransaction();
            
            // Actualizar contraseña
            $sql = "UPDATE {$this->table} SET password = :password WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $reset['usuario_id'], 'password' => $hashedPassword]);
            
            // Marcar token como utilizado
            $sql = "UPDATE recuperacion_password SET utilizado = 1, fecha_utilizacion = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $reset['id']]);
            
            $this->commit();
            
            return ['success' => true];
        } catch (Exception $e) {
            $this->rollback();
            return ['success' => false, 'message' => 'Error al restablecer contraseña'];
        }
    }
    
    /**
     * Obtiene todos los usuarios con rol
     */
    public function getAllWithRoles($page = 1, $itemsPerPage = null) {
        if ($itemsPerPage === null) {
            $itemsPerPage = ITEMS_PER_PAGE;
        }
        
        $offset = ($page - 1) * $itemsPerPage;
        
        $sql = "SELECT u.*, r.nombre as rol_nombre FROM {$this->table} u 
                INNER JOIN roles r ON u.rol_id = r.id 
                ORDER BY u.fecha_creacion DESC 
                LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->query($sql);
        $data = $stmt->fetchAll();
        
        $total = $this->count();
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
     * Activa usuario
     */
    public function activate($userId) {
        return $this->update($userId, ['activo' => 1]);
    }
    
    /**
     * Desactiva usuario
     */
    public function deactivate($userId) {
        return $this->update($userId, ['activo' => 0]);
    }
}
