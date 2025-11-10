<?php
class TabletController extends Controller {
    private $tabletModel;
    
    public function __construct() {
        Auth::requireAdmin();
        $this->tabletModel = new TabletReport();
    }
    
    public function index() {
        $reports = $this->tabletModel->all();
        $reports = array_reverse($reports); // Más recientes primero
        
        $this->view('admin/tablets', [
            'reports' => $reports,
            'title' => 'Reportes de Tablets'
        ]);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/tablets');
            return;
        }
        
        $required = ['numero_inventario', 'diagnostico', 'recomendaciones'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error'] = "El campo {$field} es requerido";
                $this->redirect('/admin/tablets');
                return;
            }
        }
        
        $data = [
            'numero_inventario' => $_POST['numero_inventario'],
            'diagnostico' => $_POST['diagnostico'],
            'recomendaciones' => $_POST['recomendaciones'],
            'user_id' => Auth::user()['id']
        ];
        
        $result = $this->tabletModel->create($data);
        
        if ($result) {
            $_SESSION['success'] = 'Reporte de tablet creado correctamente';
        } else {
            $_SESSION['error'] = 'Error al crear el reporte';
        }
        
        $this->redirect('/admin/tablets');
    }
    
    public function downloadWord($id) {
        $report = $this->tabletModel->find($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Reporte no encontrado';
            $this->redirect('/admin/tablets');
            return;
        }
        
        $filename = 'reporte_tablet_' . $report['numero_inventario'] . '_' . date('Y-m-d') . '.doc';
        
        header('Content-Type: application/msword');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        echo '<html>';
        echo '<head><meta charset="UTF-8"></head>';
        echo '<body>';
        echo '<h1>REPORTE DE REPARACIÓN DE TABLET</h1>';
        echo '<hr>';
        echo '<p><strong>Número de Inventario:</strong> ' . htmlspecialchars($report['numero_inventario']) . '</p>';
        echo '<p><strong>Fecha del Reporte:</strong> ' . date('d/m/Y', strtotime($report['created_at'])) . '</p>';
        echo '<hr>';
        echo '<h2>DIAGNÓSTICO DEL DISPOSITIVO</h2>';
        echo '<p>' . nl2br(htmlspecialchars($report['diagnostico'])) . '</p>';
        echo '<hr>';
        echo '<h2>RECOMENDACIONES</h2>';
        echo '<p>' . nl2br(htmlspecialchars($report['recomendaciones'])) . '</p>';
        echo '<hr>';
        echo '<p><em>Reporte generado el ' . date('d/m/Y H:i:s') . '</em></p>';
        echo '</body>';
        echo '</html>';
        
        exit;
    }
}
?>
