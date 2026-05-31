<?php
/**
 * Controlador API Base
 * Manejo de respuestas JSON y autenticación API
 */

class ApiController extends Controller {
    
    /**
     * Verifica autenticación API
     */
    protected function requireApiAuth() {
        $token = $this->getApiToken();
        
        if (!$token) {
            $this->json(['success' => false, 'message' => 'Token de API requerido'], 401);
        }
        
        // Verificar token válido
        $sql = "SELECT * FROM api_tokens WHERE token = :token AND activo = 1 AND fecha_expiracion > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['token' => $token]);
        $apiToken = $stmt->fetch();
        
        if (!$apiToken) {
            $this->json(['success' => false, 'message' => 'Token de API inválido o expirado'], 401);
        }
        
        return $apiToken['usuario_id'];
    }
    
    /**
     * Obtiene token de API de la solicitud
     */
    protected function getApiToken() {
        // Buscar en header Authorization
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            $matches = [];
            if (preg_match('/Bearer\s+(.*)$/i', $headers['Authorization'], $matches)) {
                return $matches[1];
            }
        }
        
        // Buscar en parámetro GET
        return $this->get('api_token', '');
    }
    
    /**
     * Respuesta JSON de éxito
     */
    protected function jsonSuccess($data = [], $message = 'Operación exitosa', $statusCode = 200) {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
    
    /**
     * Respuesta JSON de error
     */
    protected function jsonError($message = 'Error en la operación', $statusCode = 400, $errors = []) {
        $this->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }
    
    /**
     * Valida datos de solicitud
     */
    protected function validateRequest($rules, $data) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;
            
            if (strpos($rule, 'required') !== false && empty($value)) {
                $errors[$field] = "El campo {$field} es requerido";
            }
            
            if (strpos($rule, 'email') !== false && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = "El campo {$field} debe ser un email válido";
            }
            
            if (strpos($rule, 'numeric') !== false && !empty($value) && !is_numeric($value)) {
                $errors[$field] = "El campo {$field} debe ser numérico";
            }
        }
        
        return $errors;
    }
}
