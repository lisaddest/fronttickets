<?php
class AdminController extends Controller {
    private $ticketModel;
    
    public function __construct() {
        Auth::requireAdmin();
        $this->ticketModel = new Ticket();
    }
    
    public function dashboard() {
        $this->redirect('/admin/estadisticas');
    }
    
    public function statistics() {
        $filters = [
            'departamento' => $_GET['departamento'] ?? 'todos',
            'estado' => $_GET['estado'] ?? 'todos',
            'fecha_desde' => $_GET['fecha_desde'] ?? '',
            'fecha_hasta' => $_GET['fecha_hasta'] ?? ''
        ];
        
        $stats = $this->ticketModel->getStats($filters);
        $filteredTickets = $this->ticketModel->getFiltered($filters);
        $recentTickets = array_slice(array_reverse($filteredTickets), 0, 5);
        
        // Datos para gráfica semanal
        $weeklyData = $this->getWeeklyTicketData($filteredTickets);
        
        $departments = [
            'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary'],
            'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success'],
            'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info']
        ];
        
        $this->view('admin/statistics', [
            'stats' => $stats,
            'filters' => $filters,
            'recentTickets' => $recentTickets,
            'departments' => $departments,
            'weeklyData' => $weeklyData,
            'title' => 'Estadísticas'
        ]);
    }
    
    public function tickets() {
        $filters = [
            'search' => $_GET['search'] ?? '',
            'departamento' => $_GET['departamento'] ?? 'todos',
            'estado' => $_GET['estado'] ?? 'todos',
            'comandancia' => $_GET['comandancia'] ?? 'todos'
        ];
        
        $sortBy = $_GET['sort'] ?? 'fecha';
        $sortOrder = $_GET['order'] ?? 'desc';
        
        $tickets = $this->ticketModel->getFiltered($filters);
        $comandancias = $this->ticketModel->getComandancias();
        
        // Ordenar tickets
        $tickets = $this->sortTickets($tickets, $sortBy, $sortOrder);
        
        $departments = [
            'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary'],
            'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success'],
            'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info']
        ];
        
        $this->view('admin/solicitudes', [
            'tickets' => $tickets,
            'filters' => $filters,
            'comandancias' => $comandancias,
            'departments' => $departments,
            'totalTickets' => count($this->ticketModel->all()),
            'title' => 'Solicitudes'
        ]);
    }
    
    private function sortTickets($tickets, $sortBy, $sortOrder) {
        usort($tickets, function($a, $b) use ($sortBy, $sortOrder) {
            switch ($sortBy) {
                case 'fecha':
                    $aValue = strtotime($a['fechaCreacion']);
                    $bValue = strtotime($b['fechaCreacion']);
                    break;
                case 'prioridad':
                    $prioridadOrder = ['baja' => 1, 'media' => 2, 'alta' => 3, 'urgente' => 4];
                    $aValue = $prioridadOrder[$a['prioridad']];
                    $bValue = $prioridadOrder[$b['prioridad']];
                    break;
                case 'estado':
                    $aValue = $a['estado'];
                    $bValue = $b['estado'];
                    break;
                default:
                    $aValue = $a['asunto'];
                    $bValue = $b['asunto'];
            }
            
            if ($sortOrder === 'asc') {
                return $aValue <=> $bValue;
            } else {
                return $bValue <=> $aValue;
            }
        });
        
        return $tickets;
    }
    
    private function getWeeklyTicketData($tickets) {
        $weeklyData = [];
        $weeks = [];
        
        // Obtener últimas 8 semanas
        for ($i = 7; $i >= 0; $i--) {
            $startOfWeek = date('Y-m-d', strtotime("-{$i} weeks monday"));
            $endOfWeek = date('Y-m-d', strtotime("-{$i} weeks sunday"));
            $weekLabel = date('d/m', strtotime($startOfWeek)) . ' - ' . date('d/m', strtotime($endOfWeek));
            
            $weeks[] = $weekLabel;
            
            $count = 0;
            foreach ($tickets as $ticket) {
                $ticketDate = date('Y-m-d', strtotime($ticket['fechaCreacion']));
                if ($ticketDate >= $startOfWeek && $ticketDate <= $endOfWeek) {
                    $count++;
                }
            }
            
            $weeklyData[] = $count;
        }
        
        return [
            'labels' => $weeks,
            'data' => $weeklyData
        ];
    }
}
?>
