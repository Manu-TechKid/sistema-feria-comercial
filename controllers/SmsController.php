<?php
/**
 * Controlador SMS
 * Gestión de envío de SMS
 */

class SmsController extends Controller {
    
    /**
     * Envía un SMS de prueba
     */
    public function sendTest() {
        $this->requireAuth();
        $this->requirePermission('sms.enviar');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $telefono = $this->post('telefono');
        $mensaje = $this->post('mensaje');
        
        if (empty($telefono) || empty($mensaje)) {
            $this->error('Teléfono y mensaje son requeridos');
        }
        
        $result = $this->sendSms($telefono, $mensaje);
        
        if ($result['success']) {
            $this->audit('sms_enviar', 'SMS de prueba enviado', ['telefono' => $telefono]);
            $this->success([], 'SMS enviado exitosamente');
        }
        
        $this->error('Error al enviar SMS: ' . $result['message']);
    }
    
    /**
     * Envía SMS usando la configuración
     */
    private function sendSms($telefono, $mensaje) {
        // Verificar si está configurado
        if (!defined('SMS_API_KEY') || empty(SMS_API_KEY)) {
            return ['success' => false, 'message' => 'SMS no configurado'];
        }
        
        // Aquí se implementaría la integración con el proveedor de SMS
        // Por ejemplo: Twilio, Nexmo, Sinch, etc.
        
        // Ejemplo con Twilio (requiere librería twilio/sdk)
        /*
        try {
            $client = new Twilio\Rest\Client(SMS_API_KEY, SMS_API_SECRET);
            $message = $client->messages->create(
                $telefono,
                ['from' => SMS_FROM, 'body' => $mensaje]
            );
            return ['success' => true, 'message_id' => $message->sid];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
        */
        
        // Por ahora, simulamos el envío
        error_log("SMS enviado a {$telefono}: {$mensaje}");
        return ['success' => true, 'message_id' => 'SIMULATED-' . time()];
    }
    
    /**
     * Muestra configuración SMS
     */
    public function config() {
        $this->requireAuth();
        $this->requirePermission('sms.configurar');
        
        $this->view('sms/config', [
            'title' => 'Configuración SMS - ' . SITE_NAME,
            'user' => $this->getCurrentUser()
        ]);
    }
    
    /**
     * Obtiene usuario actual
     */
    private function getCurrentUser() {
        return [
            'id' => $this->session->getUserId(),
            'nombre' => $this->session->get('user_nombre'),
            'apellido' => $this->session->get('user_apellido'),
            'email' => $this->session->get('user_email'),
            'rol' => $this->session->get('user_rol'),
            'foto' => $this->session->get('user_foto')
        ];
    }
}
