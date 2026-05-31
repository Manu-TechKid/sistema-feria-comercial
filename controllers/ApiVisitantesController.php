<?php
/**
 * Controlador API Visitantes
 * Endpoints para gestión de visitantes vía API
 */

class ApiVisitantesController extends ApiController {
    
    /**
     * Busca visitantes
     */
    public function search() {
        $this->requireApiAuth();
        
        $query = $this->get('q', '');
        
        if (strlen($query) < 2) {
            $this->jsonError('La búsqueda debe tener al menos 2 caracteres');
        }
        
        $visitanteModel = $this->model('Visitante');
        $result = $visitanteModel->search($query, 1, 20);
        
        // Formatear para Select2
        $data = [];
        foreach ($result['data'] as $visitante) {
            $data[] = [
                'id' => $visitante['id'],
                'text' => $visitante['nombre'] . ' ' . $visitante['apellido'] . ' - ' . $visitante['email']
            ];
        }
        
        $this->jsonSuccess($data, 'Búsqueda completada');
    }
    
    /**
     * Lista visitantes
     */
    public function index() {
        $this->requireApiAuth();
        
        $page = $this->get('page', 1);
        $eventoId = $this->get('evento', '');
        
        $visitanteModel = $this->model('Visitante');
        
        if ($eventoId) {
            $sql = "SELECT v.*, r.fecha_registro, r.estado as estado_registro 
                    FROM visitantes v 
                    INNER JOIN registros r ON v.id = r.visitante_id 
                    WHERE r.evento_id = :evento_id 
                    ORDER BY r.fecha_registro DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['evento_id' => $eventoId]);
            $data = $stmt->fetchAll();
        } else {
            $result = $visitanteModel->paginate($page);
            $data = $result['data'];
        }
        
        $this->jsonSuccess($data, 'Visitantes obtenidos exitosamente');
    }
    
    /**
     * Obtiene un visitante específico
     */
    public function show($id) {
        $this->requireApiAuth();
        
        $visitanteModel = $this->model('Visitante');
        $visitante = $visitanteModel->find($id);
        
        if (!$visitante) {
            $this->jsonError('Visitante no encontrado', 404);
        }
        
        // Obtener historial de eventos
        $historial = $visitanteModel->getEventHistory($id);
        $visitante['historial_eventos'] = $historial;
        
        $this->jsonSuccess($visitante, 'Visitante obtenido exitosamente');
    }
    
    /**
     * Crea un nuevo visitante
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
            'apellido' => 'required',
            'email' => 'required|email'
        ];
        
        $errors = $this->validateRequest($rules, $data);
        
        if (!empty($errors)) {
            $this->jsonError('Error de validación', 422, $errors);
        }
        
        $visitanteModel = $this->model('Visitante');
        
        // Verificar si el email ya existe
        if ($visitanteModel->findByEmail($data['email'])) {
            $this->jsonError('El email ya está registrado', 409);
        }
        
        $visitanteId = $visitanteModel->create([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'email' => $data['email'],
            'telefono' => $data['telefono'] ?? '',
            'empresa' => $data['empresa'] ?? '',
            'cargo' => $data['cargo'] ?? '',
            'pais' => $data['pais'] ?? 'México',
            'estado' => $data['estado'] ?? '',
            'ciudad' => $data['ciudad'] ?? '',
            'tipo_visitante' => $data['tipo_visitante'] ?? 'general',
            'intereses' => $data['intereses'] ?? '',
            'notas' => $data['notas'] ?? ''
        ]);
        
        if ($visitanteId) {
            $this->jsonSuccess(['visitante_id' => $visitanteId], 'Visitante creado exitosamente', 201);
        }
        
        $this->jsonError('Error al crear visitante');
    }
    
    /**
     * Actualiza un visitante
     */
    public function update($id) {
        $this->requireApiAuth();
        
        if (!$this->isPost()) {
            $this->jsonError('Método no permitido', 405);
        }
        
        $visitanteModel = $this->model('Visitante');
        $visitante = $visitanteModel->find($id);
        
        if (!$visitante) {
            $this->jsonError('Visitante no encontrado', 404);
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if ($visitanteModel->update($id, $data)) {
            $this->jsonSuccess([], 'Visitante actualizado exitosamente');
        }
        
        $this->jsonError('Error al actualizar visitante');
    }
}
