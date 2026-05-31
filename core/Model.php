<?php
/**
 * Clase Model
 * Modelo base para todos los modelos
 */

class Model {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    
    /**
     * Constructor
     */
    public function __construct($db = null) {
        if ($db === null) {
            $this->db = Database::getInstance()->getConnection();
        } else {
            $this->db = $db;
        }
    }
    
    /**
     * Obtiene todos los registros
     */
    public function all($orderBy = null, $limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($orderBy !== null) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
        }
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtiene un registro por ID
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Busca registros por condiciones
     */
    public function where($conditions, $params = []) {
        $where = $this->buildWhereClause($conditions);
        $sql = "SELECT * FROM {$this->table} WHERE {$where}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Busca un registro por condiciones
     */
    public function whereFirst($conditions, $params = []) {
        $where = $this->buildWhereClause($conditions);
        $sql = "SELECT * FROM {$this->table} WHERE {$where} LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    /**
     * Crea un nuevo registro
     */
    public function create($data) {
        $data = $this->filterFillable($data);
        
        $columns = array_keys($data);
        $placeholders = array_map(function($col) { return ":{$col}"; }, $columns);
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute($data);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Actualiza un registro
     */
    public function update($id, $data) {
        $data = $this->filterFillable($data);
        
        $set = [];
        foreach (array_keys($data) as $column) {
            $set[] = "{$column} = :{$column}";
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE {$this->primaryKey} = :id";
        $data['id'] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Elimina un registro
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Elimina registros por condiciones
     */
    public function deleteWhere($conditions, $params = []) {
        $where = $this->buildWhereClause($conditions);
        $sql = "DELETE FROM {$this->table} WHERE {$where}";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    /**
     * Cuenta registros
     */
    public function count($conditions = null, $params = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if ($conditions !== null) {
            $where = $this->buildWhereClause($conditions);
            $sql .= " WHERE {$where}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return (int) $result['total'];
    }
    
    /**
     * Verifica si existe un registro
     */
    public function exists($conditions, $params = []) {
        return $this->count($conditions, $params) > 0;
    }
    
    /**
     * Obtiene registros con paginación
     */
    public function paginate($page = 1, $itemsPerPage = null, $conditions = null, $params = [], $orderBy = null) {
        if ($itemsPerPage === null) {
            $itemsPerPage = ITEMS_PER_PAGE;
        }
        
        $offset = ($page - 1) * $itemsPerPage;
        
        $sql = "SELECT * FROM {$this->table}";
        
        if ($conditions !== null) {
            $where = $this->buildWhereClause($conditions);
            $sql .= " WHERE {$where}";
        }
        
        if ($orderBy !== null) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$itemsPerPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        $total = $this->count($conditions, $params);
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
     * Ejecuta consulta SQL personalizada
     */
    public function query($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Ejecuta consulta SQL personalizada y retorna un solo registro
     */
    public function queryOne($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    /**
     * Inicia transacción
     */
    public function beginTransaction() {
        return $this->db->beginTransaction();
    }
    
    /**
     * Confirma transacción
     */
    public function commit() {
        return $this->db->commit();
    }
    
    /**
     * Revierte transacción
     */
    public function rollback() {
        return $this->db->rollBack();
    }
    
    /**
     * Construye cláusula WHERE
     */
    private function buildWhereClause($conditions) {
        if (is_string($conditions)) {
            return $conditions;
        }
        
        if (is_array($conditions)) {
            $clauses = [];
            foreach ($conditions as $key => $value) {
                if (is_numeric($key)) {
                    $clauses[] = $value;
                } else {
                    $clauses[] = "{$key} = :{$key}";
                }
            }
            return implode(' AND ', $clauses);
        }
        
        return '1=1';
    }
    
    /**
     * Filtra datos fillable
     */
    private function filterFillable($data) {
        if (empty($this->fillable)) {
            return $data;
        }
        
        return array_intersect_key($data, array_flip($this->fillable));
    }
    
    /**
     * Establece la tabla
     */
    public function setTable($table) {
        $this->table = $table;
        return $this;
    }
    
    /**
     * Establece la clave primaria
     */
    public function setPrimaryKey($key) {
        $this->primaryKey = $key;
        return $this;
    }
    
    /**
     * Establece campos fillable
     */
    public function setFillable($fillable) {
        $this->fillable = $fillable;
        return $this;
    }
}
