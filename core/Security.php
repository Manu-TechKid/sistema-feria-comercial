<?php
/**
 * Clase Security
 * Funciones de seguridad para la aplicación
 */

class Security {
    /**
     * Sanitiza entrada de datos
     */
    public static function sanitize($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Valida y filtra entrada
     */
    public static function filterInput($type, $variable, $filter = FILTER_DEFAULT, $options = []) {
        return filter_input($type, $variable, $filter, $options);
    }
    
    /**
     * Valida email
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Valida URL
     */
    public static function validateUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
    
    /**
     * Genera token CSRF
     */
    public static function generateCsrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verifica token CSRF
     */
    public static function verifyCsrfToken($token, $maxAge = 3600) {
        if (!isset($_SESSION['csrf_token']) || !isset($_SESSION['csrf_token_time'])) {
            return false;
        }
        
        if (time() - $_SESSION['csrf_token_time'] > $maxAge) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Genera código aleatorio
     */
    public static function generateRandomCode($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }
    
    /**
     * Encripta datos
     */
    public static function encrypt($data) {
        $key = ENCRYPTION_KEY;
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
        return base64_encode($iv . $encrypted);
    }
    
    /**
     * Desencripta datos
     */
    public static function decrypt($data) {
        $key = ENCRYPTION_KEY;
        $data = base64_decode($data);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
    }
    
    /**
     * Hashea contraseña
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
    }
    
    /**
     * Verifica contraseña
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Valida fortaleza de contraseña
     */
    public static function validatePasswordStrength($password) {
        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            return false;
        }
        
        // Al menos una letra mayúscula
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }
        
        // Al menos una letra minúscula
        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }
        
        // Al menos un número
        if (!preg_match('/[0-9]/', $password)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Escapa caracteres especiales para SQL
     */
    public static function escapeSql($data) {
        $db = Database::getInstance()->getConnection();
        if (is_array($data)) {
            return array_map([self::class, 'escapeSql'], $data);
        }
        return addslashes($data);
    }
    
    /**
     * Previene XSS
     */
    public static function xssClean($data) {
        if (is_array($data)) {
            return array_map([self::class, 'xssClean'], $data);
        }
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Valida IP
     */
    public static function validateIp($ip) {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }
    
    /**
     * Obtiene IP del cliente
     */
    public static function getClientIp() {
        $ip = '';
        
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        
        return self::validateIp($ip) ? $ip : '0.0.0.0';
    }
    
    /**
     * Valida User Agent
     */
    public static function getUserAgent() {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    }
    
    /**
     * Genera código de verificación
     */
    public static function generateVerificationCode($length = 6) {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $code;
    }
    
    /**
     * Genera secreto para 2FA
     */
    public static function generateTwoFactorSecret() {
        return self::generateRandomCode(32);
    }
    
    /**
     * Verifica código 2FA
     */
    public static function verifyTwoFactorCode($secret, $code) {
        require_once SITE_PATH . '/includes/PHPGangsta/GoogleAuthenticator.php';
        $ga = new PHPGangsta_GoogleAuthenticator();
        return $ga->verifyCode($secret, $code, 2);
    }
    
    /**
     * Genera URL QR para 2FA
     */
    public static function generateTwoFactorQrUrl($secret, $email, $issuer = SITE_NAME) {
        require_once SITE_PATH . '/includes/PHPGangsta/GoogleAuthenticator.php';
        $ga = new PHPGangsta_GoogleAuthenticator();
        return $ga->getQRCodeGoogleUrl($email, $secret, $issuer);
    }
    
    /**
     * Rate limiting
     */
    public static function checkRateLimit($identifier, $maxAttempts = 5, $timeWindow = 300) {
        $key = 'rate_limit_' . md5($identifier);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'attempts' => 0,
                'first_attempt' => time()
            ];
        }
        
        $data = $_SESSION[$key];
        
        // Reset si pasó el tiempo
        if (time() - $data['first_attempt'] > $timeWindow) {
            $_SESSION[$key] = [
                'attempts' => 0,
                'first_attempt' => time()
            ];
            return true;
        }
        
        // Verificar límite
        if ($data['attempts'] >= $maxAttempts) {
            return false;
        }
        
        $_SESSION[$key]['attempts']++;
        return true;
    }
    
    /**
     * Valida nombre de archivo
     */
    public static function validateFilename($filename) {
        return preg_match('/^[a-zA-Z0-9._-]+$/', $filename) === 1;
    }
    
    /**
     * Valida extensión de archivo
     */
    public static function validateFileExtension($filename, $allowedExtensions) {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($extension, $allowedExtensions);
    }
    
    /**
     * Valida tamaño de archivo
     */
    public static function validateFileSize($size, $maxSize = null) {
        if ($maxSize === null) {
            $maxSize = MAX_FILE_SIZE;
        }
        return $size <= $maxSize;
    }
    
    /**
     * Genera hash de archivo
     */
    public static function generateFileHash($filepath) {
        return hash_file('sha256', $filepath);
    }
}
