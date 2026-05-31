<?php
/**
 * Clase Router
 * Enrutador de solicitudes HTTP
 */

class Router {
    private $routes = [];
    
    /**
     * Agrega una ruta al enrutador
     */
    public function add($pattern, $handler) {
        $this->routes[] = [
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }
    
    /**
     * Despacha la solicitud al controlador correspondiente
     */
    public function dispatch() {
        $requestUri = $_SERVER['REQUEST_URI'];
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        
        // Remover query string
        $requestUri = strtok($requestUri, '?');
        
        // Remover barra final si existe
        $requestUri = rtrim($requestUri, '/');
        
        // Si está vacío, usar raíz
        if (empty($requestUri)) {
            $requestUri = '/';
        }
        
        foreach ($this->routes as $route) {
            $pattern = $route['pattern'];
            $handler = $route['handler'];
            
            // Convertir patrón a regex
            $regex = $this->patternToRegex($pattern);
            
            if (preg_match($regex, $requestUri, $matches)) {
                // Extraer parámetros
                array_shift($matches);
                
                // Parsear handler
                $parts = explode('@', $handler);
                $controllerName = $parts[0];
                $methodName = $parts[1] ?? 'index';
                
                // Cargar controlador
                $controllerFile = SITE_PATH . '/controllers/' . $controllerName . '.php';
                
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    
                    if (class_exists($controllerName)) {
                        $controller = new $controllerName();
                        
                        if (method_exists($controller, $methodName)) {
                            // Llamar método con parámetros
                            call_user_func_array([$controller, $methodName], $matches);
                            return;
                        }
                    }
                }
            }
        }
        
        // Si no se encontró ruta, mostrar 404
        $this->show404();
    }
    
    /**
     * Convierte patrón de ruta a regex
     */
    private function patternToRegex($pattern) {
        // Escapar caracteres especiales
        $pattern = str_replace('/', '\/', $pattern);
        
        // Reemplazar parámetros :id por regex
        $pattern = preg_replace('/\((\d+)\)/', '(\d+)', $pattern);
        
        return '/^' . $pattern . '$/';
    }
    
    /**
     * Muestra página 404
     */
    private function show404() {
        http_response_code(404);
        require_once SITE_PATH . '/views/errors/404.php';
        exit;
    }
    
    /**
     * Redirecciona a una URL
     */
    public static function redirect($url) {
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Obtiene URL base
     */
    public static function baseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        return $protocol . '://' . $host;
    }
    
    /**
     * Obtiene URL actual
     */
    public static function currentUrl() {
        return self::baseUrl() . $_SERVER['REQUEST_URI'];
    }
    
    /**
     * Genera URL para una ruta
     */
    public static function url($path) {
        return self::baseUrl() . $path;
    }
}
