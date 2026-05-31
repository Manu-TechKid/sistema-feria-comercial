<?php
/**
 * Clase Controller
 * Controlador base para todos los controladores
 */

class Controller {
    protected $db;
    protected $session;
    protected $security;
    protected $view;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->session = Session::getInstance();
        $this->security = new Security();
        $this->view = new View();
    }
    
    /**
     * Carga un modelo
     */
    protected function model($modelName) {
        $modelFile = SITE_PATH . '/models/' . $modelName . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            
            if (class_exists($modelName)) {
                return new $modelName($this->db);
            }
        }
        
        return null;
    }
    
    /**
     * Renderiza una vista
     */
    protected function view($viewName, $data = []) {
        $this->view->render($viewName, $data);
    }
    
    /**
     * Verifica autenticación
     */
    protected function requireAuth() {
        if (!$this->session->isAuthenticated()) {
            $this->session->setFlash('error', 'Debe iniciar sesión para acceder a esta página');
            Router::redirect('/login');
        }
    }
    
    /**
     * Verifica rol específico
     */
    protected function requireRole($role) {
        $this->requireAuth();
        
        if (!$this->session->hasRole($role)) {
            $this->session->setFlash('error', 'No tiene permisos para acceder a esta página');
            Router::redirect('/dashboard');
        }
    }
    
    /**
     * Verifica permiso específico
     */
    protected function requirePermission($permission) {
        $this->requireAuth();
        
        if (!$this->session->hasPermission($permission)) {
            $this->session->setFlash('error', 'No tiene permisos para realizar esta acción');
            Router::redirect('/dashboard');
        }
    }
    
    /**
     * Obtiene datos POST
     */
    protected function post($key = null, $default = null) {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Obtiene datos GET
     */
    protected function get($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Obtiene datos POST sanitizados
     */
    protected function postSanitized($key = null) {
        if ($key === null) {
            return $this->security->sanitize($_POST);
        }
        return $this->security->sanitize($_POST[$key] ?? '');
    }
    
    /**
     * Verifica si es solicitud POST
     */
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Verifica si es solicitud GET
     */
    protected function isGet() {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    /**
     * Verifica si es solicitud AJAX
     */
    protected function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Envía respuesta JSON
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Envía respuesta de error
     */
    protected function error($message, $statusCode = 400) {
        $this->json([
            'success' => false,
            'message' => $message
        ], $statusCode);
    }
    
    /**
     * Envía respuesta de éxito
     */
    protected function success($data = [], $message = 'Operación exitosa') {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }
    
    /**
     * Valida token CSRF
     */
    protected function validateCsrf() {
        $token = $this->post('_token');
        
        if (!$this->security->verifyCsrfToken($token)) {
            $this->error('Token CSRF inválido', 403);
        }
    }
    
    /**
     * Registra acción en auditoría
     */
    protected function audit($action, $description, $data = []) {
        $userId = $this->session->getUserId();
        
        $stmt = $this->db->prepare("INSERT INTO auditoria (usuario_id, accion, modulo, descripcion, ip_address, user_agent, datos_nuevos, fecha_creacion) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $userId,
            $action,
            debug_backtrace()[1]['class'] ?? 'Unknown',
            $description,
            $this->security->getClientIp(),
            $this->security->getUserAgent(),
            json_encode($data)
        ]);
    }
    
    /**
     * Paginación
     */
    protected function paginate($total, $page = 1, $itemsPerPage = null) {
        if ($itemsPerPage === null) {
            $itemsPerPage = ITEMS_PER_PAGE;
        }
        
        $totalPages = ceil($total / $itemsPerPage);
        $offset = ($page - 1) * $itemsPerPage;
        
        return [
            'total' => $total,
            'page' => $page,
            'items_per_page' => $itemsPerPage,
            'total_pages' => $totalPages,
            'offset' => $offset,
            'has_next' => $page < $totalPages,
            'has_prev' => $page > 1
        ];
    }
    
    /**
     * Sube archivo
     */
    protected function uploadFile($file, $directory, $allowedTypes = null) {
        if ($allowedTypes === null) {
            $allowedTypes = ALLOWED_FILE_TYPES;
        }
        
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowedTypes)) {
            return ['success' => false, 'message' => 'Tipo de archivo no permitido'];
        }
        
        if ($file['size'] > MAX_FILE_SIZE) {
            return ['success' => false, 'message' => 'El archivo excede el tamaño máximo'];
        }
        
        $filename = uniqid() . '_' . time() . '.' . $fileExt;
        $filepath = $directory . $filename;
        
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
        }
        
        return ['success' => false, 'message' => 'Error al subir el archivo'];
    }
    
    /**
     * Envía email
     */
    protected function sendEmail($to, $subject, $body, $attachments = []) {
        return sendEmail($to, $subject, $body, $attachments);
    }
    
    /**
     * Envía SMS
     */
    protected function sendSms($to, $message) {
        return sendSms($to, $message);
    }
}
