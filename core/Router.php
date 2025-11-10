<?php
class Router {
    private $routes = [];
    
    public function get($uri, $controller) {
        $this->routes['GET'][$uri] = $controller;
    }
    
    public function post($uri, $controller) {
        $this->routes['POST'][$uri] = $controller;
    }
    
    public function dispatch($uri, $method) {
        // Limpiar URI
        $uri = rtrim($uri, '/');
        if (empty($uri)) $uri = '/';
        
        // Buscar ruta exacta
        if (isset($this->routes[$method][$uri])) {
            $this->callController($this->routes[$method][$uri]);
            return;
        }
        
        // Buscar rutas con parámetros
        foreach ($this->routes[$method] as $route => $controller) {
            $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';
            
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Remover el match completo
                $this->callController($controller, $matches);
                return;
            }
        }
        
        // 404 - Ruta no encontrada
        http_response_code(404);
        echo "404 - Página no encontrada";
    }
    
    private function callController($controller, $params = []) {
        list($controllerName, $method) = explode('@', $controller);
        
        if (class_exists($controllerName)) {
            $controllerInstance = new $controllerName();
            if (method_exists($controllerInstance, $method)) {
                call_user_func_array([$controllerInstance, $method], $params);
            } else {
                echo "Método {$method} no encontrado en {$controllerName}";
            }
        } else {
            echo "Controlador {$controllerName} no encontrado";
        }
    }
}
?>
