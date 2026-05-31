<?php
/**
 * Controlador API Eventos
 * Endpoints para gestión de eventos vía API
 */

class ApiEventosController extends ApiController {
    
    /**
     * Lista todos los eventos
     */
    public function index() {
        $this->requireApiAuth();
        
        $eventoModel = $this->model('Evento');
        $eventos = $eventoModel->getActiveEvents();
        
        $this->jsonSuccess($eventos, 'Eventos obtenidos exitosamente');
    }
    
    /**
     * Obtiene un evento específico
     */
    public function show($id) {
        $this->requireApiAuth();
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($id);
        
        if (!$evento) {
            $this->jsonError('Evento no encontrado', 404);
        }
        
        // Obtener estadísticas
        $stats = $eventoModel->getEventStats($id);
        $evento['estadisticas'] = $stats;
        
        $this->jsonSuccess($evento, 'Evento obtenido exitosamente');
    }
    
    /**
     * Crea un nuevo evento
     */
    public function create() {
        $this->requireApiAuth();
        
        if (!$this->isPost()) {
            $this->jsonError('Método no permitido', 405);
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validaciones
        $rules = [
            'nombre' => 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'ubicacion' => 'required'
        ];
        
        $errors = $this->validateRequest($rules, $data);
        
        if (!empty($errors)) {
            $this->jsonError('Error de validación', 422, $errors);
        }
        
        $eventoModel = $this->model('Evento');
        $eventoId = $eventoModel->create([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? '',
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => $data['fecha_fin'],
            'ubicacion' => $data['ubicacion'],
            'capacidad' => $data['capacidad'] ?? 0,
            'tipo' => $data['tipo'] ?? 'presencial',
            'estado' => $data['estado'] ?? 'activo',
            'creado_por' => $this->session->getUserId()
        ]);
        
        if ($eventoId) {
            $this->jsonSuccess(['evento_id' => $eventoId], 'Evento creado exitosamente', 201);
        }
        
        $this->jsonError('Error al crear evento');
    }
    
    /**
     * Actualiza un evento
     */
    public function update($id) {
        $this->requireApiAuth();
        
        if (!$this->isPost()) {
            $this->jsonError('Método no permitido', 405);
        }
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($id);
        
        if (!$evento) {
            $this->jsonError('Evento no encontrado', 404);
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if ($eventoModel->update($id, $data)) {
            $this->jsonSuccess([], 'Evento actualizado exitosamente');
        }
        
        $this->jsonError('Error al actualizar evento');
    }
    
    /**
     * Elimina un evento
     */
    public function delete($id) {
        $this->requireApiAuth();
        
        $eventoModel = $this->model('Evento');
        $evento = $eventoModel->find($id);
        
        if (!$evento) {
            $this->jsonError('Evento no encontrado', 404);
        }
        
        if ($eventoModel->delete($id)) {
            $this->jsonSuccess([], 'Evento eliminado exitosamente');
        }
        
        $this->jsonError('Error al eliminar evento');
    }
}
