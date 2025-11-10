<?php
class TicketController extends Controller {
    private $ticketModel;
    
    public function __construct() {
        $this->ticketModel = new Ticket();
    }
    
    public function updateStatus() {
        Auth::requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/solicitudes');
            return;
        }
        
        $ticketId = $_POST['ticket_id'] ?? '';
        $newStatus = $_POST['nuevo_estado'] ?? '';
        
        if (empty($ticketId) || empty($newStatus)) {
            $_SESSION['error'] = 'Datos incompletos';
            $this->redirect('/admin/solicitudes');
            return;
        }
        
        $result = $this->ticketModel->updateStatus($ticketId, $newStatus);
        
        if ($result) {
            $_SESSION['success'] = 'Estado actualizado correctamente';
        } else {
            $_SESSION['error'] = 'Error al actualizar el estado';
        }
        
        $queryString = $_SERVER['QUERY_STRING'] ?? '';
        $this->redirect('/admin/solicitudes?' . $queryString);
    }
    
    public function show($id) {
        Auth::requireAdmin();
        
        $ticket = $this->ticketModel->find($id);
        
        if (!$ticket) {
            $_SESSION['error'] = 'Ticket no encontrado';
            $this->redirect('/admin/solicitudes');
            return;
        }
        
        $departments = [
            'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary'],
            'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success'],
            'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info']
        ];
        
        $this->view('admin/ticket-detail', [
            'ticket' => $ticket,
            'departments' => $departments,
            'title' => 'Detalle del Ticket - ' . $ticket['id']
        ]);
    }
    
    public function edit($id) {
        Auth::requireAdmin();
        
        $ticket = $this->ticketModel->find($id);
        
        if (!$ticket) {
            $_SESSION['error'] = 'Ticket no encontrado';
            $this->redirect('/admin/solicitudes');
            return;
        }
        
        $departments = [
            'sistemas' => ['name' => 'Sistemas'],
            'mantenimiento' => ['name' => 'Mantenimiento'],
            'pcm' => ['name' => 'PCM']
        ];
        
        $comandancias = [
            'Comandancia General',
            'Comandancia Norte',
            'Comandancia Sur',
            'Comandancia Este',
            'Comandancia Oeste',
            'Comandancia Central'
        ];
        
        $this->view('admin/ticket-edit', [
            'ticket' => $ticket,
            'departments' => $departments,
            'comandancias' => $comandancias,
            'title' => 'Editar Ticket - ' . $ticket['id']
        ]);
    }
    
    public function update($id) {
        Auth::requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/solicitudes');
            return;
        }
        
        $ticket = $this->ticketModel->find($id);
        if (!$ticket) {
            $_SESSION['error'] = 'Ticket no encontrado';
            $this->redirect('/admin/solicitudes');
            return;
        }
        
        $required = ['nombre', 'email', 'comandancia', 'departamento', 'asunto', 'descripcion'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error'] = "El campo {$field} es requerido";
                $this->redirect('/admin/tickets/' . $id . '/edit');
                return;
            }
        }
        
        $updateData = [
            'nombre' => $_POST['nombre'],
            'email' => $_POST['email'],
            'telefono' => $_POST['telefono'] ?? '',
            'comandancia' => $_POST['comandancia'],
            'departamento' => $_POST['departamento'],
            'asunto' => $_POST['asunto'],
            'descripcion' => $_POST['descripcion'],
            'prioridad' => $_POST['prioridad'] ?? 'media',
            'estado' => $_POST['estado'] ?? $ticket['estado'],
            'fechaActualizacion' => date('Y-m-d H:i:s')
        ];
        
        $result = $this->ticketModel->update($id, $updateData);
        
        if ($result) {
            $_SESSION['success'] = 'Ticket actualizado correctamente';
            $this->redirect('/admin/tickets/' . $id);
        } else {
            $_SESSION['error'] = 'Error al actualizar el ticket';
            $this->redirect('/admin/tickets/' . $id . '/edit');
        }
    }
    
    public function delete($id) {
        Auth::requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error'] = 'Método no permitido';
            $this->redirect('/admin/solicitudes');
            return;
        }
        
        $result = $this->ticketModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Ticket eliminado correctamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el ticket';
        }
        
        $this->redirect('/admin/solicitudes');
    }
}
?>
