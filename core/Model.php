<?php
class Model {
    protected $db;
    protected $table;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function all() {
        return $this->db->getAll($this->table);
    }
    
    public function find($id) {
        return $this->db->find($this->table, $id);
    }
    
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    public function update($id, $data) {
        return $this->db->update($this->table, $id, $data);
    }
    
    public function delete($id) {
        return $this->db->delete($this->table, $id);
    }
    
    public function where($conditions) {
        return $this->db->where($this->table, $conditions);
    }
}
?>
