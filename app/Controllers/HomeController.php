<?php
class HomeController extends Controller {
    private $ticketModel;
    
    public function __construct() {
        $this->ticketModel = new Ticket();
    }
    
    public function index() {
        $departments = [
            'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary', 'desc' => 'Problemas de software, hardware y redes'],
            'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success', 'desc' => 'Reparaciones y mantenimiento de equipos'],
            'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info', 'desc' => 'Gestión de procesos y mejora continua']
        ];
        
        $comandancias = [
            'Comandancia General',
            'Comandancia Norte',
            'Comandancia Sur',
            'Comandancia Este',
            'Comandancia Oeste',
            'Comandancia Central'
        ];
        
        // Verificar si hay mensaje de éxito
        $showSuccess = isset($_SESSION['ticket_created']);
        $ticketNumber = $showSuccess ? $_SESSION['ticket_created'] : '';
        
        if ($showSuccess) {
            unset($_SESSION['ticket_created']);
        }
        
        $this->view('home/index', [
            'departments' => $departments,
            'comandancias' => $comandancias,
            'showSuccess' => $showSuccess,
            'ticketNumber' => $ticketNumber,
            'title' => 'Sistema de Tickets',
            'isLoggedIn' => Auth::check(),
            'user' => Auth::user()
        ]);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
            return;
        }
        
        // Validar datos
        $required = ['nombre', 'email', 'comandancia', 'departamento', 'asunto', 'descripcion'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error'] = "El campo {$field} es requerido";
                $this->redirect('/');
                return;
            }
        }
        
        // Crear ticket
        $ticketData = [
            'nombre' => $_POST['nombre'],
            'email' => $_POST['email'],
            'telefono' => $_POST['telefono'] ?? '',
            'comandancia' => $_POST['comandancia'],
            'departamento' => $_POST['departamento'],
            'asunto' => $_POST['asunto'],
            'descripcion' => $_POST['descripcion'],
            'prioridad' => $_POST['prioridad'] ?? 'media'
        ];
        
        $ticket = $this->ticketModel->create($ticketData);
        
        if ($ticket) {
            $_SESSION['ticket_created'] = $ticket['id'];
            $this->redirect('/?success=1');
        } else {
            $_SESSION['error'] = 'Error al crear el ticket';
            $this->redirect('/');
        }
    }
}
?>
