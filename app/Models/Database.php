<?php
class Database {
    private static $instance = null;
    private $dataPath;
    
    private function __construct() {
        $this->dataPath = DATA_PATH;
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getAll($table) {
        $file = $this->dataPath . $table . '.json';
        if (!file_exists($file)) {
            return [];
        }
        
        $data = file_get_contents($file);
        return json_decode($data, true) ?: [];
    }
    
    public function find($table, $id) {
        $data = $this->getAll($table);
        foreach ($data as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }
    
    public function insert($table, $data) {
        $allData = $this->getAll($table);
        
        // Generar ID si no existe
        if (!isset($data['id'])) {
            $data['id'] = $this->generateId($table);
        }
        
        $allData[] = $data;
        return $this->saveData($table, $allData) ? $data : false;
    }
    
    public function update($table, $id, $data) {
        $allData = $this->getAll($table);
        
        foreach ($allData as $key => $item) {
            if ($item['id'] === $id) {
                $allData[$key] = array_merge($item, $data);
                return $this->saveData($table, $allData) ? $allData[$key] : false;
            }
        }
        
        return false;
    }
    
    public function delete($table, $id) {
        $allData = $this->getAll($table);
        
        foreach ($allData as $key => $item) {
            if ($item['id'] === $id) {
                unset($allData[$key]);
                $allData = array_values($allData); // Reindexar
                return $this->saveData($table, $allData);
            }
        }
        
        return false;
    }
    
    public function where($table, $conditions) {
        $data = $this->getAll($table);
        
        return array_filter($data, function($item) use ($conditions) {
            foreach ($conditions as $field => $value) {
                if (!isset($item[$field]) || $item[$field] !== $value) {
                    return false;
                }
            }
            return true;
        });
    }
    
    private function saveData($table, $data) {
        $file = $this->dataPath . $table . '.json';
        return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT)) !== false;
    }
    
    private function generateId($table) {
        if ($table === 'tickets') {
            return 'TK-' . substr(time(), -6);
        }
        return uniqid();
    }
}
?>
