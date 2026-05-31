<?php
/**
 * Modelo Documento
 * Gestión de documentos
 */

class Documento extends Model {
    protected $table = 'documentos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre', 'descripcion', 'tipo', 'categoria', 'ruta_archivo',
        'tamano', 'mime_type', 'entidad_tipo', 'entidad_id', 'subido_por'
    ];
    
    /**
     * Obtiene documentos por entidad
     */
    public function getByEntity($entidadTipo, $entidadId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE entidad_tipo = :entidad_tipo AND entidad_id = :entidad_id 
                ORDER BY fecha_subida DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'entidad_tipo' => $entidadTipo,
            'entidad_id' => $entidadId
        ]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene documentos por categoría
     */
    public function getByCategory($categoria, $page = 1) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE categoria = :categoria 
                ORDER BY fecha_subida DESC";
        
        $itemsPerPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $itemsPerPage;
        $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['categoria' => $categoria]);
        $data = $stmt->fetchAll();
        
        // Contar total
        $countSql = "SELECT COUNT(*) FROM {$this->table} WHERE categoria = :categoria";
        $stmt = $this->db->prepare($countSql);
        $stmt->execute(['categoria' => $categoria]);
        $total = $stmt->fetchColumn();
        
        $totalPages = ceil($total / $itemsPerPage);
        
        return [
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'items_per_page' => $itemsPerPage,
                'total_pages' => $totalPages,
                'has_next' => $page < $totalPages,
                'has_prev' => $page > 1
            ]
        ];
    }
    
    /**
     * Sube un documento
     */
    public function upload($file, $entidadTipo, $entidadId, $categoria, $nombre, $descripcion = '') {
        $uploadDir = UPLOAD_DIR . 'documentos/';
        
        // Crear directorio si no existe
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validar archivo
        $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'image/jpeg', 'image/png', 'image/gif'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'message' => 'Tipo de archivo no permitido'];
        }
        
        if ($file['size'] > 10485760) { // 10MB
            return ['success' => false, 'message' => 'El archivo excede el tamaño máximo de 10MB'];
        }
        
        // Generar nombre único
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        // Mover archivo
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => false, 'message' => 'Error al subir el archivo'];
        }
        
        // Guardar en base de datos
        $documentoId = $this->create([
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'tipo' => $extension,
            'categoria' => $categoria,
            'ruta_archivo' => '/uploads/documentos/' . $filename,
            'tamano' => $file['size'],
            'mime_type' => $file['type'],
            'entidad_tipo' => $entidadTipo,
            'entidad_id' => $entidadId,
            'subido_por' => $this->session->getUserId()
        ]);
        
        if ($documentoId) {
            return ['success' => true, 'documento_id' => $documentoId];
        }
        
        return ['success' => false, 'message' => 'Error al guardar el documento'];
    }
    
    /**
     * Elimina un documento
     */
    public function deleteDocument($documentoId) {
        $documento = $this->find($documentoId);
        
        if (!$documento) {
            return ['success' => false, 'message' => 'Documento no encontrado'];
        }
        
        // Eliminar archivo físico
        $filepath = SITE_PATH . '/public' . $documento['ruta_archivo'];
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        
        // Eliminar registro
        if ($this->delete($documentoId)) {
            return ['success' => true];
        }
        
        return ['success' => false, 'message' => 'Error al eliminar el documento'];
    }
}
