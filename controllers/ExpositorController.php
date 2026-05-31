<?php
/**
 * Controlador Expositor
 * Gestión de expositores
 */

class ExpositorController extends Controller {
    
    /**
     * Muestra lista de expositores
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('expositores.ver');
        
        $page = $this->get('page', 1);
        $search = $this->get('search', '');
        
        $expositorModel = $this->model('Expositor');
        
        if (!empty($search)) {
            $result = $expositorModel->search($search, $page);
        } else {
            $result = $expositorModel->paginate($page);
        }
        
        $this->view('expositor/index', [
            'title' => 'Expositores - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'expositores' => $result['data'],
            'pagination' => $result['pagination'],
            'search' => $search
        ]);
    }
    
    /**
     * Muestra formulario de creación
     */
    public function create() {
        $this->requireAuth();
        $this->requirePermission('expositores.crear');
        
        $this->view('expositor/create', [
            'title' => 'Crear Expositor - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa creación de expositor
     */
    public function store() {
        $this->requireAuth();
        $this->requirePermission('expositores.crear');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        $data = [
            'nombre' => $this->postSanitized('nombre'),
            'descripcion' => $this->postSanitized('descripcion'),
            'sitio_web' => $this->postSanitized('sitio_web'),
            'email_contacto' => $this->postSanitized('email_contacto'),
            'telefono_contacto' => $this->postSanitized('telefono_contacto'),
            'pais' => $this->postSanitized('pais', 'México'),
            'estado' => $this->postSanitized('estado'),
            'ciudad' => $this->postSanitized('ciudad'),
            'industria' => $this->postSanitized('industria'),
            'tamano_empresa' => $this->post('tamano_empresa'),
            'estado' => $this->post('estado', 'activo'),
            'creado_por' => $this->session->getUserId()
        ];
        
        // Validaciones
        if (empty($data['nombre']) || empty($data['email_contacto'])) {
            $this->error('Por favor complete los campos requeridos');
        }
        
        // Manejar logo
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFile($_FILES['logo'], UPLOAD_DIR . 'logos-expositores/', ['jpg', 'jpeg', 'png', 'gif']);
            if ($upload['success']) {
                $data['logo'] = '/uploads/logos-expositores/' . $upload['filename'];
            }
        }
        
        $expositorModel = $this->model('Expositor');
        $expositorId = $expositorModel->create($data);
        
        if ($expositorId) {
            $this->audit('expositor_crear', 'Expositor creado', ['expositor_id' => $expositorId, 'nombre' => $data['nombre']]);
            $this->success(['expositor_id' => $expositorId], 'Expositor creado exitosamente');
        }
        
        $this->error('Error al crear expositor');
    }
    
    /**
     * Muestra formulario de edición
     */
    public function edit($id) {
        $this->requireAuth();
        $this->requirePermission('expositores.editar');
        
        $expositorModel = $this->model('Expositor');
        $expositor = $expositorModel->find($id);
        
        if (!$expositor) {
            $this->session->setFlash('error', 'Expositor no encontrado');
            Router::redirect('/expositores');
        }
        
        $this->view('expositor/edit', [
            'title' => 'Editar Expositor - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'expositor' => $expositor,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa actualización de expositor
     */
    public function update($id) {
        $this->requireAuth();
        $this->requirePermission('expositores.editar');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        $expositorModel = $this->model('Expositor');
        $expositor = $expositorModel->find($id);
        
        if (!$expositor) {
            $this->error('Expositor no encontrado');
        }
        
        $data = [
            'nombre' => $this->postSanitized('nombre'),
            'descripcion' => $this->postSanitized('descripcion'),
            'sitio_web' => $this->postSanitized('sitio_web'),
            'email_contacto' => $this->postSanitized('email_contacto'),
            'telefono_contacto' => $this->postSanitized('telefono_contacto'),
            'pais' => $this->postSanitized('pais'),
            'estado' => $this->postSanitized('estado'),
            'ciudad' => $this->postSanitized('ciudad'),
            'industria' => $this->postSanitized('industria'),
            'tamano_empresa' => $this->post('tamano_empresa'),
            'estado' => $this->post('estado')
        ];
        
        if (empty($data['nombre']) || empty($data['email_contacto'])) {
            $this->error('Por favor complete los campos requeridos');
        }
        
        // Manejar logo
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFile($_FILES['logo'], UPLOAD_DIR . 'logos-expositores/', ['jpg', 'jpeg', 'png', 'gif']);
            if ($upload['success']) {
                $data['logo'] = '/uploads/logos-expositores/' . $upload['filename'];
            }
        }
        
        if ($expositorModel->update($id, $data)) {
            $this->audit('expositor_editar', 'Expositor actualizado', ['expositor_id' => $id, 'nombre' => $data['nombre']]);
            $this->success([], 'Expositor actualizado exitosamente');
        }
        
        $this->error('Error al actualizar expositor');
    }
    
    /**
     * Elimina un expositor
     */
    public function delete($id) {
        $this->requireAuth();
        $this->requirePermission('expositores.eliminar');
        
        $expositorModel = $this->model('Expositor');
        $expositor = $expositorModel->find($id);
        
        if (!$expositor) {
            $this->error('Expositor no encontrado');
        }
        
        if ($expositorModel->delete($id)) {
            $this->audit('expositor_eliminar', 'Expositor eliminado', ['expositor_id' => $id, 'nombre' => $expositor['nombre']]);
            $this->success([], 'Expositor eliminado exitosamente');
        }
        
        $this->error('Error al eliminar expositor');
    }
    
    /**
     * Muestra detalles de un expositor
     */
    public function show($id) {
        $this->requireAuth();
        $this->requirePermission('expositores.ver');
        
        $expositorModel = $this->model('Expositor');
        $expositor = $expositorModel->find($id);
        
        if (!$expositor) {
            $this->session->setFlash('error', 'Expositor no encontrado');
            Router::redirect('/expositores');
        }
        
        // Obtener estadísticas
        $stats = $expositorModel->getStats($id);
        
        // Obtener stands
        $stands = $expositorModel->getStands($id);
        
        $this->view('expositor/show', [
            'title' => 'Detalle de Expositor - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'expositor' => $expositor,
            'stats' => $stats,
            'stands' => $stands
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
