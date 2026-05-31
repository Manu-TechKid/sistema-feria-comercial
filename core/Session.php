<?php
/**
 * Clase Session
 * Manejo de sesiones de usuario con seguridad
 */

class Session {
    private static $instance = null;
    
    /**
     * Constructor privado para implementar Singleton
     */
    private function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start([
                'cookie_httponly' => true,
                'cookie_secure' => isset($_SERVER['HTTPS']),
                'cookie_samesite' => 'Strict',
                'use_strict_mode' => true,
                'use_only_cookies' => true
            ]);
        }
        
        // Regenerar ID de sesión periódicamente para seguridad
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } else if (time() - $_SESSION['created'] > 1800) {
            session_regenerate_id(true);
            $_SESSION['created'] = time();
        }
    }
    
    /**
     * Obtiene la instancia única de Session
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Establece un valor en la sesión
     */
    public function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    /**
     * Obtiene un valor de la sesión
     */
    public function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * Verifica si existe una clave en la sesión
     */
    public function has($key) {
        return isset($_SESSION[$key]);
    }
    
    /**
     * Elimina una clave de la sesión
     */
    public function remove($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    /**
     * Establece datos de usuario en sesión
     */
    public function setUser($userData) {
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['user_nombre'] = $userData['nombre'];
        $_SESSION['user_apellido'] = $userData['apellido'];
        $_SESSION['user_email'] = $userData['email'];
        $_SESSION['user_rol'] = $userData['rol_nombre'];
        $_SESSION['user_rol_id'] = $userData['rol_id'];
        $_SESSION['user_foto'] = $userData['foto'] ?? null;
        $_SESSION['user_permisos'] = $userData['permisos'] ?? [];
        $_SESSION['ultimo_acceso'] = time();
    }
    
    /**
     * Obtiene el ID del usuario actual
     */
    public function getUserId() {
        return $this->get('user_id');
    }
    
    /**
     * Verifica si el usuario está autenticado
     */
    public function isAuthenticated() {
        return $this->has('user_id') && !empty($this->get('user_id'));
    }
    
    /**
     * Verifica si el usuario tiene un rol específico
     */
    public function hasRole($role) {
        return $this->get('user_rol') === $role;
    }
    
    /**
     * Verifica si el usuario tiene un permiso específico
     */
    public function hasPermission($permission) {
        $permissions = $this->get('user_permisos', []);
        return in_array($permission, $permissions);
    }
    
    /**
     * Establece un mensaje flash
     */
    public function setFlash($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }
    
    /**
     * Obtiene y elimina un mensaje flash
     */
    public function getFlash($type) {
        if (isset($_SESSION['flash'][$type])) {
            $message = $_SESSION['flash'][$type];
            unset($_SESSION['flash'][$type]);
            return $message;
        }
        return null;
    }
    
    /**
     * Verifica si hay mensajes flash
     */
    public function hasFlash($type) {
        return isset($_SESSION['flash'][$type]);
    }
    
    /**
     * Destruye la sesión
     */
    public function destroy() {
        $_SESSION = [];
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
    
    /**
     * Regenera el ID de sesión
     */
    public function regenerate() {
        session_regenerate_id(true);
    }
    
    /**
     * Previene clonación
     */
    private function __clone() {}
    
    /**
     * Previene deserialización
     */
    public function __wakeup() {
        throw new Exception("No se puede deserializar un singleton");
    }
}
