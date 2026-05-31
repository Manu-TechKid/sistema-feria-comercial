<?php
/**
 * Controlador Documento
 * Gestión de documentos
 */

class DocumentoController extends Controller {
    
    /**
     * Muestra lista de documentos
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('documentos.ver');
        
        $page = $this->get('page', 1);
        $categoria = $this->get('categoria', '');
        
        $documentoModel = $this->model('Documento');
        
        if ($categoria) {
            $result = $documentoModel->getByCategory($categoria, $page);
        } else {
            $result = $documentoModel->paginate($page);
        }
        
        $this->view('documento/index', [
            'title' => 'Documentos - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'documentos' => $result['data'],
            'pagination' => $result['pagination'],
            'categoria' => $categoria
        ]);
    }
    
    /**
     * Sube un documento
     */
    public function upload() {
        $this->requireAuth();
        $this->requirePermission('documentos.subir');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $entidadTipo = $this->post('entidad_tipo');
        $entidadId = $this->post('entidad_id');
        $categoria = $this->post('categoria');
        $nombre = $this->postSanitized('nombre');
        $descripcion = $this->postSanitized('descripcion');
        
        if (empty($nombre) || empty($categoria)) {
            $this->error('Nombre y categoría son requeridos');
        }
        
        if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
            $this->error('Archivo requerido');
        }
        
        $documentoModel = $this->model('Documento');
        $result = $documentoModel->upload($_FILES['archivo'], $entidadTipo, $entidadId, $categoria, $nombre, $descripcion);
        
        if ($result['success']) {
            $this->audit('documento_subir', 'Documento subido', ['documento_id' => $result['documento_id'], 'nombre' => $nombre]);
            $this->success($result, 'Documento subido exitosamente');
        }
        
        $this->error($result['message']);
    }
    
    /**
     * Descarga un documento
     */
    public function download($id) {
        $this->requireAuth();
        $this->requirePermission('documentos.descargar');
        
        $documentoModel = $this->model('Documento');
        $documento = $documentoModel->find($id);
        
        if (!$documento) {
            $this->session->setFlash('error', 'Documento no encontrado');
            Router::redirect('/documentos');
        }
        
        $filepath = SITE_PATH . '/public' . $documento['ruta_archivo'];
        
        if (!file_exists($filepath)) {
            $this->session->setFlash('error', 'Archivo no encontrado');
            Router::redirect('/documentos');
        }
        
        header('Content-Type: ' . $documento['mime_type']);
        header('Content-Disposition: attachment; filename="' . $documento['nombre'] . '.' . $documento['tipo'] . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }
    
    /**
     * Elimina un documento
     */
    public function delete($id) {
        $this->requireAuth();
        $this->requirePermission('documentos.eliminar');
        
        $documentoModel = $this->model('Documento');
        $result = $documentoModel->deleteDocument($id);
        
        if ($result['success']) {
            $this->audit('documento_eliminar', 'Documento eliminado', ['documento_id' => $id]);
            $this->success([], 'Documento eliminado exitosamente');
        }
        
        $this->error($result['message']);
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
