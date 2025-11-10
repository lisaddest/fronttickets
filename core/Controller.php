<?php
class Controller {
    protected function view($view, $data = []) {
        extract($data);
        
        // Iniciar buffer de salida
        ob_start();
        
        // Incluir la vista
        $viewFile = "../app/Views/{$view}.php";
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo "Vista {$view} no encontrada";
        }
        
        // Obtener contenido del buffer
        $content = ob_get_clean();
        
        // Incluir layout
        include "../app/Views/layouts/app.php";
    }
    
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
    
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
?>
