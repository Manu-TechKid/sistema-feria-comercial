<?php
/**
 * Modelo CodigoQr
 * Gestión de códigos QR para visitantes
 */

class CodigoQr extends Model {
    protected $table = 'codigos_qr';
    protected $primaryKey = 'id';
    protected $fillable = [
        'registro_id', 'visitante_id', 'evento_id', 'codigo_unico',
        'ruta_imagen', 'fecha_expiracion', 'estado'
    ];
    
    /**
     * Genera código QR para un registro
     */
    public function generateForRegistration($registroId, $visitanteId, $eventoId) {
        $codigoUnico = $this->generateUniqueCode();
        
        // Generar imagen QR
        require_once SITE_PATH . '/includes/phpqrcode/qrlib.php';
        $filename = 'qr_' . uniqid() . '.png';
        $filepath = UPLOAD_DIR . 'qrcodes/' . $filename;
        
        // Crear directorio si no existe
        if (!is_dir(UPLOAD_DIR . 'qrcodes/')) {
            mkdir(UPLOAD_DIR . 'qrcodes/', 0755, true);
        }
        
        // Datos para el QR
        $qrData = json_encode([
            'registro_id' => $registroId,
            'visitante_id' => $visitanteId,
            'evento_id' => $eventoId,
            'codigo' => $codigoUnico
        ]);
        
        QRcode::png($qrData, $filepath, QR_ERROR_CORRECTION, QR_SIZE);
        
        // Guardar en base de datos
        return $this->create([
            'registro_id' => $registroId,
            'visitante_id' => $visitanteId,
            'evento_id' => $eventoId,
            'codigo_unico' => $codigoUnico,
            'ruta_imagen' => '/uploads/qrcodes/' . $filename,
            'estado' => 'activo'
        ]);
    }
    
    /**
     * Valida un código QR
     */
    public function validate($codigoUnico, $eventoId = null) {
        $sql = "SELECT qr.*, r.estado as estado_registro, v.nombre, v.apellido, v.email 
                FROM {$this->table} qr 
                INNER JOIN registros r ON qr.registro_id = r.id 
                INNER JOIN visitantes v ON qr.visitante_id = v.id 
                WHERE qr.codigo_unico = :codigo AND qr.estado = 'activo'";
        
        if ($eventoId) {
            $sql .= " AND qr.evento_id = :evento_id";
        }
        
        $sql .= " LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $params = ['codigo' => $codigoUnico];
        if ($eventoId) {
            $params['evento_id'] = $eventoId;
        }
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    /**
     * Reemite código QR
     */
    public function reissue($registroId) {
        // Obtener código QR existente
        $sql = "SELECT * FROM {$this->table} WHERE registro_id = :registro_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['registro_id' => $registroId]);
        $qr = $stmt->fetch();
        
        if ($qr) {
            // Desactivar código anterior
            $this->update($qr['id'], ['estado' => 'inactivo']);
            
            // Generar nuevo código
            return $this->generateForRegistration($qr['registro_id'], $qr['visitante_id'], $qr['evento_id']);
        }
        
        return false;
    }
    
    /**
     * Genera código único
     */
    private function generateUniqueCode() {
        do {
            $code = 'QR-' . strtoupper(substr(md5(uniqid()), 0, 12));
        } while ($this->exists(['codigo_unico' => $code]));
        
        return $code;
    }
}
