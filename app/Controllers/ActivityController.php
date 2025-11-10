<?php
class ActivityController extends Controller {
    private $activityModel;
    
    public function __construct() {
        Auth::requireAdmin();
        $this->activityModel = new ActivityReport();
    }
    
    public function index() {
        $reports = $this->activityModel->all();
        $reports = array_reverse($reports); // Más recientes primero
        
        $this->view('admin/activities', [
            'reports' => $reports,
            'title' => 'Registro de Actividades'
        ]);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/activities');
            return;
        }
        
        $required = ['fecha', 'area', 'reporte', 'resultados'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error'] = "El campo {$field} es requerido";
                $this->redirect('/admin/activities');
                return;
            }
        }
        
        $data = [
            'fecha' => $_POST['fecha'],
            'area' => $_POST['area'],
            'reporte' => $_POST['reporte'],
            'resultados' => $_POST['resultados'],
            'user_id' => Auth::user()['id']
        ];
        
        $result = $this->activityModel->create($data);
        
        if ($result) {
            $_SESSION['success'] = 'Reporte de actividad creado correctamente';
        } else {
            $_SESSION['error'] = 'Error al crear el reporte';
        }
        
        $this->redirect('/admin/activities');
    }
    
    public function downloadExcel() {
        $reports = $this->activityModel->all();
        
        // Crear contenido CSV (Excel compatible)
        $filename = 'reporte_actividades_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados
        fputcsv($output, ['Fecha', 'Área', 'Reporte', 'Resultados/Observaciones', 'Fecha Creación'], ';');
        
        // Datos
        foreach ($reports as $report) {
            fputcsv($output, [
                $report['fecha'],
                str_replace('_', ' ', ucwords($report['area'])),
                $report['reporte'],
                $report['resultados'],
                $report['created_at']
            ], ';');
        }
        
        fclose($output);
        exit;
    }
}
?>
