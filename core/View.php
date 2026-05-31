<?php
/**
 * Clase View
 * Motor de vistas simple
 */

class View {
    private $viewPath;
    private $data = [];
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->viewPath = SITE_PATH . '/views/';
    }
    
    /**
     * Renderiza una vista
     */
    public function render($viewName, $data = []) {
        $this->data = array_merge($this->data, $data);
        
        // Extraer variables para que estén disponibles en la vista
        extract($this->data);
        
        $viewFile = $this->viewPath . $viewName . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("Vista no encontrada: {$viewName}");
        }
        
        // Iniciar buffer de salida
        ob_start();
        
        // Incluir vista
        include $viewFile;
        
        // Obtener contenido del buffer
        $content = ob_get_clean();
        
        // Si es una vista completa (con layout), renderizar
        if (strpos($viewName, 'layouts/') === false) {
            $this->renderLayout($content);
        } else {
            echo $content;
        }
    }
    
    /**
     * Renderiza el layout
     */
    private function renderLayout($content) {
        $layoutFile = $this->viewPath . 'layouts/main.php';
        
        if (file_exists($layoutFile)) {
            extract($this->data);
            include $layoutFile;
        } else {
            echo $content;
        }
    }
    
    /**
     * Establece datos para la vista
     */
    public function set($key, $value) {
        $this->data[$key] = $value;
        return $this;
    }
    
    /**
     * Establece múltiples datos
     */
    public function setData($data) {
        $this->data = array_merge($this->data, $data);
        return $this;
    }
    
    /**
     * Obtiene datos de la vista
     */
    public function get($key, $default = null) {
        return $this->data[$key] ?? $default;
    }
    
    /**
     * Renderiza una vista parcial
     */
    public function partial($partialName, $data = []) {
        $partialData = array_merge($this->data, $data);
        extract($partialData);
        
        $partialFile = $this->viewPath . 'partials/' . $partialName . '.php';
        
        if (file_exists($partialFile)) {
            include $partialFile;
        }
    }
    
    /**
     * Escapa HTML
     */
    public function escape($value) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Renderiza vista JSON (para AJAX)
     */
    public function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Renderiza error
     */
    public function error($message, $statusCode = 500) {
        http_response_code($statusCode);
        $this->data['error_message'] = $message;
        $this->render('errors/error');
        exit;
    }
    
    /**
     * Renderiza error 404
     */
    public function notFound() {
        http_response_code(404);
        $this->render('errors/404');
        exit;
    }
    
    /**
     * Renderiza error 403
     */
    public function forbidden($message = 'Acceso denegado') {
        http_response_code(403);
        $this->data['error_message'] = $message;
        $this->render('errors/403');
        exit;
    }
    
    /**
     * Renderiza error 500
     */
    public function serverError($message = 'Error del servidor') {
        http_response_code(500);
        $this->data['error_message'] = $message;
        $this->render('errors/500');
        exit;
    }
}
