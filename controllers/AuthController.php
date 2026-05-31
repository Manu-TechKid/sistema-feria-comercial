<?php
/**
 * Controlador Auth
 * Manejo de autenticación y autorización
 */

class AuthController extends Controller {
    
    /**
     * Muestra formulario de login
     */
    public function login() {
        // Si ya está autenticado, redirigir al dashboard
        if ($this->session->isAuthenticated()) {
            Router::redirect('/dashboard');
        }
        
        $this->view('auth/login', [
            'title' => 'Iniciar Sesión - ' . SITE_NAME,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa login
     */
    public function authenticate() {
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $email = $this->postSanitized('email');
        $password = $this->post('password');
        $twoFactorCode = $this->post('two_factor_code');
        
        // Validar campos
        if (empty($email) || empty($password)) {
            $this->error('Por favor complete todos los campos');
        }
        
        // Verificar rate limiting
        if (!$this->security->checkRateLimit($email, 5, 300)) {
            $this->error('Demasiados intentos. Por favor espere 5 minutos');
        }
        
        $usuarioModel = $this->model('Usuario');
        $result = $usuarioModel->verifyCredentials($email, $password);
        
        if (!$result['success']) {
            $this->error($result['message']);
        }
        
        $user = $result['user'];
        
        // Verificar 2FA si está habilitado
        if ($user['dos_factor_habilitado'] == 1) {
            if (empty($twoFactorCode)) {
                // Solicitar código 2FA
                $this->json([
                    'success' => true,
                    'require_two_factor' => true,
                    'message' => 'Se requiere código de autenticación de dos factores'
                ]);
            }
            
            if (!$this->security->verifyTwoFactorCode($user['dos_factor_secreto'], $twoFactorCode)) {
                $this->error('Código 2FA inválido');
            }
        }
        
        // Obtener usuario con permisos
        $userWithPermissions = $usuarioModel->findByIdWithPermissions($user['id']);
        
        // Establecer sesión
        $this->session->setUser($userWithPermissions);
        
        // Actualizar último acceso
        $usuarioModel->updateLastAccess($user['id']);
        
        // Registrar en auditoría
        $this->audit('login', 'Usuario inició sesión', ['email' => $email]);
        
        // Registrar sesión en base de datos
        $this->registerSession($user['id']);
        
        $this->success([
            'redirect' => '/dashboard'
        ], 'Login exitoso');
    }
    
    /**
     * Cierra sesión
     */
    public function logout() {
        if ($this->session->isAuthenticated()) {
            $userId = $this->session->getUserId();
            
            // Registrar en auditoría
            $this->audit('logout', 'Usuario cerró sesión');
            
            // Eliminar sesión de base de datos
            $this->unregisterSession($userId);
            
            // Destruir sesión
            $this->session->destroy();
        }
        
        Router::redirect('/login');
    }
    
    /**
     * Muestra formulario de registro
     */
    public function register() {
        // Si ya está autenticado, redirigir al dashboard
        if ($this->session->isAuthenticated()) {
            Router::redirect('/dashboard');
        }
        
        $rolModel = $this->model('Rol');
        $roles = $rolModel->all();
        
        $this->view('auth/register', [
            'title' => 'Registrarse - ' . SITE_NAME,
            'csrf_token' => $this->security->generateCsrfToken(),
            'roles' => $roles
        ]);
    }
    
    /**
     * Procesa registro
     */
    public function processRegister() {
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $nombre = $this->postSanitized('nombre');
        $apellido = $this->postSanitized('apellido');
        $email = $this->postSanitized('email');
        $password = $this->post('password');
        $confirmPassword = $this->post('confirm_password');
        $telefono = $this->postSanitized('telefono');
        $rolId = $this->post('rol_id', 7); // Por defecto visitante
        
        // Validar campos
        if (empty($nombre) || empty($apellido) || empty($email) || empty($password)) {
            $this->error('Por favor complete todos los campos requeridos');
        }
        
        // Validar email
        if (!$this->security->validateEmail($email)) {
            $this->error('Email inválido');
        }
        
        // Validar contraseña
        if ($password !== $confirmPassword) {
            $this->error('Las contraseñas no coinciden');
        }
        
        if (!$this->security->validatePasswordStrength($password)) {
            $this->error('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número');
        }
        
        // Verificar si el email ya existe
        $usuarioModel = $this->model('Usuario');
        if ($usuarioModel->exists(['email' => $email])) {
            $this->error('El email ya está registrado');
        }
        
        // Crear usuario
        $hashedPassword = $this->security->hashPassword($password);
        
        $userId = $usuarioModel->create([
            'rol_id' => $rolId,
            'nombre' => $nombre,
            'apellido' => $apellido,
            'email' => $email,
            'password' => $hashedPassword,
            'telefono' => $telefono,
            'activo' => 1,
            'email_verificado' => 0
        ]);
        
        if (!$userId) {
            $this->error('Error al crear usuario');
        }
        
        // Generar token de verificación
        $token = $usuarioModel->generateVerificationToken($userId);
        
        // Enviar email de verificación
        $verificationUrl = Router::baseUrl() . "/verificar-email?token={$token}";
        $body = $this->getVerificationEmailBody($nombre, $verificationUrl);
        
        $this->sendEmail($email, 'Verifica tu email', $body);
        
        // Registrar en auditoría
        $this->audit('registro', 'Nuevo usuario registrado', ['email' => $email]);
        
        $this->success([], 'Registro exitoso. Por favor verifica tu email');
    }
    
    /**
     * Verifica email
     */
    public function verifyEmail() {
        $token = $this->get('token');
        
        if (empty($token)) {
            $this->session->setFlash('error', 'Token de verificación inválido');
            Router::redirect('/login');
        }
        
        $usuarioModel = $this->model('Usuario');
        
        $sql = "SELECT id FROM usuarios WHERE token_verificacion = :token LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['token' => $token]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $this->session->setFlash('error', 'Token de verificación inválido o expirado');
            Router::redirect('/login');
        }
        
        if ($usuarioModel->verifyEmail($user['id'])) {
            $this->session->setFlash('success', 'Email verificado exitosamente. Ya puedes iniciar sesión');
        } else {
            $this->session->setFlash('error', 'Error al verificar email');
        }
        
        Router::redirect('/login');
    }
    
    /**
     * Muestra formulario de recuperación de contraseña
     */
    public function forgotPassword() {
        $this->view('auth/forgot-password', [
            'title' => 'Recuperar Contraseña - ' . SITE_NAME,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa solicitud de recuperación
     */
    public function processForgotPassword() {
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $email = $this->postSanitized('email');
        
        if (empty($email)) {
            $this->error('Por favor ingrese su email');
        }
        
        if (!$this->security->validateEmail($email)) {
            $this->error('Email inválido');
        }
        
        $usuarioModel = $this->model('Usuario');
        $user = $usuarioModel->findByEmail($email);
        
        if (!$user) {
            // No revelar si el email existe o no
            $this->success([], 'Si el email existe, recibirás instrucciones para recuperar tu contraseña');
        }
        
        // Generar token de recuperación
        $token = $usuarioModel->createPasswordReset($user['id']);
        
        if ($token) {
            // Enviar email de recuperación
            $resetUrl = Router::baseUrl() . "/restablecer-password?token={$token}";
            $body = $this->getResetEmailBody($user['nombre'], $resetUrl);
            
            $this->sendEmail($email, 'Restablecer Contraseña', $body);
            
            // Registrar en auditoría
            $this->audit('recuperar_password', 'Solicitud de recuperación de contraseña', ['email' => $email]);
        }
        
        $this->success([], 'Si el email existe, recibirás instrucciones para recuperar tu contraseña');
    }
    
    /**
     * Muestra formulario de restablecimiento
     */
    public function resetPassword() {
        $token = $this->get('token');
        
        if (empty($token)) {
            $this->session->setFlash('error', 'Token inválido');
            Router::redirect('/recuperar-password');
        }
        
        $usuarioModel = $this->model('Usuario');
        $reset = $usuarioModel->verifyResetToken($token);
        
        if (!$reset) {
            $this->session->setFlash('error', 'Token inválido o expirado');
            Router::redirect('/recuperar-password');
        }
        
        $this->view('auth/reset-password', [
            'title' => 'Restablecer Contraseña - ' . SITE_NAME,
            'csrf_token' => $this->security->generateCsrfToken(),
            'token' => $token
        ]);
    }
    
    /**
     * Procesa restablecimiento de contraseña
     */
    public function processResetPassword() {
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $token = $this->post('token');
        $password = $this->post('password');
        $confirmPassword = $this->post('confirm_password');
        
        if (empty($token) || empty($password)) {
            $this->error('Por favor complete todos los campos');
        }
        
        if ($password !== $confirmPassword) {
            $this->error('Las contraseñas no coinciden');
        }
        
        if (!$this->security->validatePasswordStrength($password)) {
            $this->error('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número');
        }
        
        $usuarioModel = $this->model('Usuario');
        $result = $usuarioModel->resetPassword($token, $password);
        
        if (!$result['success']) {
            $this->error($result['message']);
        }
        
        // Registrar en auditoría
        $this->audit('restablecer_password', 'Contraseña restablecida');
        
        $this->success([], 'Contraseña restablecida exitosamente');
    }
    
    /**
     * Configura 2FA
     */
    public function setupTwoFactor() {
        $this->requireAuth();
        
        $userId = $this->session->getUserId();
        $usuarioModel = $this->model('Usuario');
        $user = $usuarioModel->find($userId);
        
        if ($user['dos_factor_habilitado'] == 1) {
            $this->session->setFlash('info', 'El 2FA ya está habilitado');
            Router::redirect('/perfil');
        }
        
        // Generar secreto
        $secret = $this->security->generateTwoFactorSecret();
        $qrUrl = $this->security->generateTwoFactorQrUrl($secret, $user['email']);
        
        $this->view('auth/setup-2fa', [
            'title' => 'Configurar Autenticación de Dos Factores - ' . SITE_NAME,
            'secret' => $secret,
            'qr_url' => $qrUrl,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Habilita 2FA
     */
    public function enableTwoFactor() {
        $this->requireAuth();
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $secret = $this->post('secret');
        $code = $this->post('code');
        
        if (empty($secret) || empty($code)) {
            $this->error('Por favor complete todos los campos');
        }
        
        // Verificar código
        if (!$this->security->verifyTwoFactorCode($secret, $code)) {
            $this->error('Código inválido');
        }
        
        $userId = $this->session->getUserId();
        $usuarioModel = $this->model('Usuario');
        
        if ($usuarioModel->enableTwoFactor($userId, $secret)) {
            // Registrar en auditoría
            $this->audit('2fa_habilitado', 'Autenticación de dos factores habilitada');
            
            $this->success([], '2FA habilitado exitosamente');
        }
        
        $this->error('Error al habilitar 2FA');
    }
    
    /**
     * Deshabilita 2FA
     */
    public function disableTwoFactor() {
        $this->requireAuth();
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $userId = $this->session->getUserId();
        $usuarioModel = $this->model('Usuario');
        
        if ($usuarioModel->disableTwoFactor($userId)) {
            // Registrar en auditoría
            $this->audit('2fa_deshabilitado', 'Autenticación de dos factores deshabilitada');
            
            $this->success([], '2FA deshabilitado exitosamente');
        }
        
        $this->error('Error al deshabilitar 2FA');
    }
    
    /**
     * Registra sesión en base de datos
     */
    private function registerSession($userId) {
        $sessionId = session_id();
        $ipAddress = $this->security->getClientIp();
        $userAgent = $this->security->getUserAgent();
        $expiration = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);
        
        $sql = "INSERT INTO sesiones (usuario_id, session_id, ip_address, user_agent, fecha_expiracion) 
                VALUES (:usuario_id, :session_id, :ip_address, :user_agent, :fecha_expiracion)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'usuario_id' => $userId,
            'session_id' => $sessionId,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'fecha_expiracion' => $expiration
        ]);
    }
    
    /**
     * Elimina sesión de base de datos
     */
    private function unregisterSession($userId) {
        $sessionId = session_id();
        
        $sql = "UPDATE sesiones SET activa = 0 WHERE usuario_id = :usuario_id AND session_id = :session_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'usuario_id' => $userId,
            'session_id' => $sessionId
        ]);
    }
    
    /**
     * Genera cuerpo de email de verificación
     */
    private function getVerificationEmailBody($nombre, $url) {
        return "
        <html>
        <head>
            <title>Verifica tu Email</title>
        </head>
        <body>
            <h2>Hola {$nombre}</h2>
            <p>Gracias por registrarte en " . SITE_NAME . "</p>
            <p>Por favor verifica tu email haciendo clic en el siguiente enlace:</p>
            <p><a href='{$url}'>Verificar Email</a></p>
            <p>Si no creaste esta cuenta, puedes ignorar este email.</p>
        </body>
        </html>
        ";
    }
    
    /**
     * Genera cuerpo de email de recuperación
     */
    private function getResetEmailBody($nombre, $url) {
        return "
        <html>
        <head>
            <title>Restablecer Contraseña</title>
        </head>
        <body>
            <h2>Hola {$nombre}</h2>
            <p>Has solicitado restablecer tu contraseña en " . SITE_NAME . "</p>
            <p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p>
            <p><a href='{$url}'>Restablecer Contraseña</a></p>
            <p>Este enlace expirará en 1 hora.</p>
            <p>Si no solicitaste este cambio, puedes ignorar este email.</p>
        </body>
        </html>
        ";
    }
}
