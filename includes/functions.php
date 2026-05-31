<?php
/**
 * Funciones Helper Globales
 * Sistema de Registro de Visitantes para Ferias Comerciales
 */

/**
 * Sanitizar entrada de datos
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Generar token CSRF
 */
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redireccionar a una URL
 */
function redirect($url) {
    header("Location: {$url}");
    exit;
}

/**
 * Verificar si el usuario está autenticado
 */
function isAuthenticated() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Verificar si el usuario tiene un rol específico
 */
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Verificar si el usuario tiene permiso
 */
function hasPermission($permission) {
    if (!isset($_SESSION['user_permissions'])) {
        return false;
    }
    return in_array($permission, $_SESSION['user_permissions']);
}

/**
 * Requerir autenticación
 */
function requireAuth() {
    if (!isAuthenticated()) {
        redirect('/login');
    }
}

/**
 * Requerir rol específico
 */
function requireRole($role) {
    requireAuth();
    if (!hasRole($role)) {
        redirect('/dashboard');
    }
}

/**
 * Formatear fecha
 */
function formatDate($date, $format = 'd/m/Y H:i') {
    return date($format, strtotime($date));
}

/**
 * Generar código único
 */
function generateUniqueId($prefix = '') {
    return $prefix . uniqid() . bin2hex(random_bytes(4));
}

/**
 * Validar email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Encriptar contraseña
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verificar contraseña
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generar código QR
 */
function generateQrCode($data, $filename = null) {
    require_once SITE_PATH . '/includes/phpqrcode/qrlib.php';
    
    if ($filename === null) {
        $filename = UPLOAD_DIR . 'qrcodes/' . generateUniqueId('qr_') . '.png';
    }
    
    QRcode::png($data, $filename, QR_ERROR_CORRECTION, QR_SIZE);
    return $filename;
}

/**
 * Subir archivo
 */
function uploadFile($file, $directory, $allowedTypes = null) {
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
    
    $filename = generateUniqueId() . '.' . $fileExt;
    $filepath = $directory . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
    }
    
    return ['success' => false, 'message' => 'Error al subir el archivo'];
}

/**
 * Enviar email
 */
function sendEmail($to, $subject, $body, $attachments = []) {
    require_once SITE_PATH . '/includes/PHPMailer/PHPMailer.php';
    require_once SITE_PATH . '/includes/PHPMailer/SMTP.php';
    require_once SITE_PATH . '/includes/PHPMailer/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($to);
        
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        
        foreach ($attachments as $attachment) {
            $mail->addAttachment($attachment);
        }
        
        $mail->send();
        return ['success' => true];
    } catch (Exception $e) {
        return ['success' => false, 'message' => $mail->ErrorInfo];
    }
}

/**
 * Enviar SMS
 */
function sendSms($to, $message) {
    if (empty(TWILIO_SID) || empty(TWILIO_TOKEN)) {
        return ['success' => false, 'message' => 'SMS no configurado'];
    }
    
    require_once SITE_PATH . '/includes/twilio/autoload.php';
    
    try {
        $client = new Twilio\Rest\Client(TWILIO_SID, TWILIO_TOKEN);
        $client->messages->create(
            $to,
            [
                'from' => TWILIO_FROM,
                'body' => $message
            ]
        );
        return ['success' => true];
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * Registrar en auditoría
 */
function auditLog($action, $description, $userId = null) {
    if (!AUDIT_ENABLED) {
        return;
    }
    
    if ($userId === null && isAuthenticated()) {
        $userId = $_SESSION['user_id'];
    }
    
    $db = Database::getInstance()->getConnection();
    
    $stmt = $db->prepare("INSERT INTO auditoria (usuario_id, accion, descripcion, ip_address, user_agent, fecha_creacion) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([
        $userId,
        $action,
        $description,
        $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
        $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
    ]);
}

/**
 * Paginar resultados
 */
function paginate($query, $page = 1, $itemsPerPage = null) {
    if ($itemsPerPage === null) {
        $itemsPerPage = ITEMS_PER_PAGE;
    }
    
    $offset = ($page - 1) * $itemsPerPage;
    $limit = "LIMIT {$itemsPerPage} OFFSET {$offset}";
    
    return $query . ' ' . $limit;
}

/**
 * Generar respuesta JSON
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Obtener IP del cliente
 */
function getClientIp() {
    $ip = '';
    
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    
    return $ip;
}

/**
 * Generar slug
 */
function generateSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

/**
 * Truncar texto
 */
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Formatear número
 */
function formatNumber($number, $decimals = 2) {
    return number_format($number, $decimals, ',', '.');
}

/**
 * Formatear moneda
 */
function formatCurrency($amount, $currency = 'USD') {
    return $currency . ' ' . formatNumber($amount);
}

/**
 * Calcular edad
 */
function calculateAge($birthdate) {
    $birth = new DateTime($birthdate);
    $today = new DateTime();
    return $today->diff($birth)->y;
}

/**
 * Validar fecha
 */
function isValidDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Obtener diferencia de tiempo
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'hace un momento';
    } elseif ($diff < 3600) {
        return 'hace ' . floor($diff / 60) . ' minutos';
    } elseif ($diff < 86400) {
        return 'hace ' . floor($diff / 3600) . ' horas';
    } elseif ($diff < 604800) {
        return 'hace ' . floor($diff / 86400) . ' días';
    } else {
        return formatDate($datetime);
    }
}
