<?php
class Ticket extends Model {
    protected $table = 'tickets';
    
    public function create($data) {
        // Agregar timestamps
        $data['fechaCreacion'] = date('Y-m-d H:i:s');
        $data['fechaActualizacion'] = date('Y-m-d H:i:s');
        $data['estado'] = $data['estado'] ?? 'sin_evaluar';
        
        return parent::create($data);
    }
    
    public function updateStatus($id, $status) {
        return $this->update($id, [
            'estado' => $status,
            'fechaActualizacion' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function getByDepartment($department) {
        return $this->where(['departamento' => $department]);
    }
    
    public function getByStatus($status) {
        return $this->where(['estado' => $status]);
    }
    
    public function getStats($filters = []) {
        $tickets = $this->getFiltered($filters);
        
        return [
            'total' => count($tickets),
            'pendientes' => count(array_filter($tickets, fn($t) => $t['estado'] === 'pendiente')),
            'atendidos' => count(array_filter($tickets, fn($t) => $t['estado'] === 'atendido')),
            'cancelados' => count(array_filter($tickets, fn($t) => $t['estado'] === 'cancelado')),
            'sinEvaluar' => count(array_filter($tickets, fn($t) => $t['estado'] === 'sin_evaluar')),
            'sistemas' => count(array_filter($tickets, fn($t) => $t['departamento'] === 'sistemas')),
            'mantenimiento' => count(array_filter($tickets, fn($t) => $t['departamento'] === 'mantenimiento')),
            'pcm' => count(array_filter($tickets, fn($t) => $t['departamento'] === 'pcm'))
        ];
    }
    
    public function getFiltered($filters) {
        $tickets = $this->all();
        
        return array_filter($tickets, function($ticket) use ($filters) {
            // Filtro por departamento
            if (!empty($filters['departamento']) && $filters['departamento'] !== 'todos') {
                if ($ticket['departamento'] !== $filters['departamento']) {
                    return false;
                }
            }
            
            // Filtro por estado
            if (!empty($filters['estado']) && $filters['estado'] !== 'todos') {
                if ($ticket['estado'] !== $filters['estado']) {
                    return false;
                }
            }
            
            // Filtro por comandancia
            if (!empty($filters['comandancia']) && $filters['comandancia'] !== 'todos') {
                if ($ticket['comandancia'] !== $filters['comandancia']) {
                    return false;
                }
            }
            
            // Filtro por búsqueda
            if (!empty($filters['search'])) {
                $search = strtolower($filters['search']);
                $searchFields = ['asunto', 'nombre', 'id', 'descripcion'];
                $found = false;
                
                foreach ($searchFields as $field) {
                    if (stripos($ticket[$field], $search) !== false) {
                        $found = true;
                        break;
                    }
                }
                
                if (!$found) return false;
            }
            
            // Filtro por fecha
            if (!empty($filters['fecha_desde'])) {
                if (strtotime($ticket['fechaCreacion']) < strtotime($filters['fecha_desde'])) {
                    return false;
                }
            }
            
            if (!empty($filters['fecha_hasta'])) {
                if (strtotime($ticket['fechaCreacion']) > strtotime($filters['fecha_hasta'] . ' 23:59:59')) {
                    return false;
                }
            }
            
            return true;
        });
    }
    
    public function getComandancias() {
        $tickets = $this->all();
        $comandancias = array_unique(array_column($tickets, 'comandancia'));
        sort($comandancias);
        return $comandancias;
    }
}
?>
