<?php
/**
 * Controlador Evento
 * Gestión de eventos
 */

class EventoController extends Controller {
    
    /**
     * Muestra lista de eventos
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('eventos.ver');
        
        $page = $this->get('page', 1);
        $search = $this->get('search', '');
        $estado = $this->get('estado', '');
        
        $eventoModel = $this->model('Evento');
        
        if (!empty($search)) {
            $result = $eventoModel->search($search, $page);
        } elseif (!empty($estado)) {
            $result = $eventoModel->getByStatus($estado, $page);
        } else {
            $result = $eventoModel->paginate($page);
        }
        
        $this->view('evento/index', [
            'title' => 'Eventos - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'eventos' => $result['data'],
            'pagination' => $result['pagination'],
            'search' => $search,
            'estado' => $estado
        ]);
    }
    
    /**
     * Muestra formulario de creación
     */
    public function create() {
        $this->requireAuth();
        $this->requirePermission('eventos.crear');
        
        $this->view('evento/create', [
            'title' => 'Crear Evento - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa creación de evento
     */
    public function store() {
        $this->requireAuth();
        $this->requirePermission('eventos.crear');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        $data = [
            'nombre' => $this->postSanitized('nombre'),
            'descripcion' => $this->postSanitized('descripcion'),
            'categoria' => $this->postSanitized('categoria'),
            'ubicacion' => $this->postSanitized('ubicacion'),
            'direccion' => $this->postSanitized('direccion'),
            'ciudad' => $this->postSanitized('ciudad'),
            'estado' => $this->postSanitized('estado'),
            'pais' => $this->postSanitized('pais', 'México'),
            'fecha_inicio' => $this->post('fecha_inicio'),
            'fecha_fin' => $this->post('fecha_fin'),
            'hora_apertura' => $this->post('hora_apertura'),
            'hora_cierre' => $this->post('hora_cierre'),
            'capacidad_maxima' => $this->post('capacidad_maxima') ? (int)$this->post('capacidad_maxima') : null,
            'estado' => $this->post('estado', 'programado'),
            'tipo' => $this->post('tipo', 'presencial'),
            'url_virtual' => $this->postSanitized('url_virtual'),
            'organizador' => $this->postSanitized('organizador'),
            'contacto_organizador' => $this->postSanitized('contacto_organizador'),
            'telefono_organizador' => $this->postSanitized('telefono_organizador'),
            'requisitos' => $this->postSanitized('requisitos'),
            'notas' => $this->postSanitized('notas'),
            'creado_por' => $this->session->getUserId()
        ];
        
        // Validaciones
        if (empty($data['nombre']) || empty($data['fecha_inicio']) || empty($data['fecha_fin'])) {
            $this->error('Por favor complete los campos requeridos');
        }
        
        // Validar fechas
        if (strtotime($data['fecha_inicio']) > strtotime($data['fecha_fin'])) {
            $this->error('La fecha de inicio debe ser anterior a la fecha de fin');
        }
        
        // Manejar imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFile($_FILES['imagen'], UPLOAD_DIR . 'eventos/', ['jpg', 'jpeg', 'png', 'gif']);
            if ($upload['success']) {
                $data['imagen'] = '/uploads/eventos/' . $upload['filename'];
            }
        }
        
        // Manejar logo
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFile($_FILES['logo'], UPLOAD_DIR . 'logos/', ['jpg', 'jpeg', 'png', 'gif']);
            if ($upload['success']) {
                $data['logo'] = '/uploads/logos/' . $upload['filename'];
            }
        }
        
        // Generar código único
        $data['codigo'] = $this->generateUniqueCode();
        
        $eventoModel = $this->model('Evento');
        $eventoId = $eventoModel->create($data);
        
        if ($eventoId) {
            $this->audit('evento_crear', 'Evento creado', ['evento_id' => $eventoId, 'nombre' => $data['nombre']]);
            $this->success(['evento_id' => $eventoId], 'Evento creado exitosamente');
        }
        
        $this->error('Error al crear evento');
    }
    
    /**
     * Muestra formulario de edición
     */
    public function edit($id) {
        $this->requireAuth();
        $this->requirePermission('eventos.editar');
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($id);
        
        if (!$evento) {
            $this->session->setFlash('error', 'Evento no encontrado');
            Router::redirect('/eventos');
        }
        
        $this->view('evento/edit', [
            'title' => 'Editar Evento - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'evento' => $evento,
            'csrf_token' => $this->security->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesa actualización de evento
     */
    public function update($id) {
        $this->requireAuth();
        $this->requirePermission('eventos.editar');
        
        if (!$this->isPost()) {
            $this->error('Método no permitido', 405);
        }
        
        $this->validateCsrf();
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($id);
        
        if (!$evento) {
            $this->error('Evento no encontrado');
        }
        
        $data = [
            'nombre' => $this->postSanitized('nombre'),
            'descripcion' => $this->postSanitized('descripcion'),
            'categoria' => $this->postSanitized('categoria'),
            'ubicacion' => $this->postSanitized('ubicacion'),
            'direccion' => $this->postSanitized('direccion'),
            'ciudad' => $this->postSanitized('ciudad'),
            'estado' => $this->postSanitized('estado'),
            'pais' => $this->postSanitized('pais', 'México'),
            'fecha_inicio' => $this->post('fecha_inicio'),
            'fecha_fin' => $this->post('fecha_fin'),
            'hora_apertura' => $this->post('hora_apertura'),
            'hora_cierre' => $this->post('hora_cierre'),
            'capacidad_maxima' => $this->post('capacidad_maxima') ? (int)$this->post('capacidad_maxima') : null,
            'estado' => $this->post('estado'),
            'tipo' => $this->post('tipo'),
            'url_virtual' => $this->postSanitized('url_virtual'),
            'organizador' => $this->postSanitized('organizador'),
            'contacto_organizador' => $this->postSanitized('contacto_organizador'),
            'telefono_organizador' => $this->postSanitized('telefono_organizador'),
            'requisitos' => $this->postSanitized('requisitos'),
            'notas' => $this->postSanitized('notas')
        ];
        
        // Validaciones
        if (empty($data['nombre']) || empty($data['fecha_inicio']) || empty($data['fecha_fin'])) {
            $this->error('Por favor complete los campos requeridos');
        }
        
        // Validar fechas
        if (strtotime($data['fecha_inicio']) > strtotime($data['fecha_fin'])) {
            $this->error('La fecha de inicio debe ser anterior a la fecha de fin');
        }
        
        // Manejar imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFile($_FILES['imagen'], UPLOAD_DIR . 'eventos/', ['jpg', 'jpeg', 'png', 'gif']);
            if ($upload['success']) {
                $data['imagen'] = '/uploads/eventos/' . $upload['filename'];
            }
        }
        
        // Manejar logo
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFile($_FILES['logo'], UPLOAD_DIR . 'logos/', ['jpg', 'jpeg', 'png', 'gif']);
            if ($upload['success']) {
                $data['logo'] = '/uploads/logos/' . $upload['filename'];
            }
        }
        
        if ($eventoModel->update($id, $data)) {
            $this->audit('evento_editar', 'Evento actualizado', ['evento_id' => $id, 'nombre' => $data['nombre']]);
            $this->success([], 'Evento actualizado exitosamente');
        }
        
        $this->error('Error al actualizar evento');
    }
    
    /**
     * Elimina un evento
     */
    public function delete($id) {
        $this->requireAuth();
        $this->requirePermission('eventos.eliminar');
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($id);
        
        if (!$evento) {
            $this->error('Evento no encontrado');
        }
        
        if ($eventoModel->delete($id)) {
            $this->audit('evento_eliminar', 'Evento eliminado', ['evento_id' => $id, 'nombre' => $evento['nombre']]);
            $this->success([], 'Evento eliminado exitosamente');
        }
        
        $this->error('Error al eliminar evento');
    }
    
    /**
     * Muestra detalles de un evento
     */
    public function show($id) {
        $this->requireAuth();
        $this->requirePermission('eventos.ver');
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->getWithStats($id);
        
        if (!$evento) {
            $this->session->setFlash('error', 'Evento no encontrado');
            Router::redirect('/eventos');
        }
        
        // Obtener registros del evento
        $sql = "SELECT r.*, v.nombre, v.apellido, v.empresa 
                FROM registros r 
                INNER JOIN visitantes v ON r.visitante_id = v.id 
                WHERE r.evento_id = :evento_id 
                ORDER BY r.fecha_registro DESC 
                LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['evento_id' => $id]);
        $registros = $stmt->fetchAll();
        
        $this->view('evento/show', [
            'title' => 'Detalle de Evento - ' . SITE_NAME,
            'user' => $this->getCurrentUser(),
            'evento' => $evento,
            'registros' => $registros
        ]);
    }
    
    /**
     * Clona un evento
     */
    public function clone($id) {
        $this->requireAuth();
        $this->requirePermission('eventos.crear');
        
        $eventoModel = $this->model('Evento');
        $original = $eventoModel->find($id);
        
        if (!$original) {
            $this->error('Evento no encontrado');
        }
        
        $newId = $eventoModel->cloneEvent($id);
        
        if ($newId) {
            $this->audit('evento_clonar', 'Evento clonado', ['original_id' => $id, 'nuevo_id' => $newId]);
            $this->success(['evento_id' => $newId], 'Evento clonado exitosamente');
        }
        
        $this->error('Error al clonar evento');
    }
    
    /**
     * Genera código único para evento
     */
    private function generateUniqueCode() {
        do {
            $code = 'EVT-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while ($this->db->query("SELECT COUNT(*) FROM eventos WHERE codigo = '{$code}'")->fetchColumn() > 0);
        
        return $code;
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
