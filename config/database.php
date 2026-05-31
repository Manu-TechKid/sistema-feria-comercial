<?php
/**
 * Clase de Conexión a Base de Datos
 * Utiliza PDO con prepared statements para seguridad
 */

class Database {
    private static $instance = null;
    private $connection;
    
    /**
     * Constructor privado para implementar Singleton
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
            die("Error de conexión a la base de datos. Por favor contacte al administrador.");
        }
    }
    
    /**
     * Obtiene la instancia única de la conexión
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Obtiene la conexión PDO
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Previene clonación de la instancia
     */
    private function __clone() {}
    
    /**
     * Previene deserialización de la instancia
     */
    public function __wakeup() {
        throw new Exception("No se puede deserializar un singleton");
    }
    
    /**
     * Registra errores en el log
     */
    private function logError($message) {
        if (LOG_ERRORS) {
            $logFile = SITE_PATH . '/logs/database.log';
            $timestamp = date('Y-m-d H:i:s');
            $logMessage = "[{$timestamp}] ERROR: {$message}\n";
            file_put_contents($logFile, $logMessage, FILE_APPEND);
        }
    }
    
    /**
     * Cierra la conexión
     */
    public function close() {
        $this->connection = null;
    }
}
