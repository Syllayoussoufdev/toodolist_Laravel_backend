<?php 
// =============================================================================
// ROUTEUR FINAL (classes/Router.php)
// =============================================================================

class Router {
    private $routes = [];
    private $basePath = '';
    
    public function __construct($basePath = '') {
        $this->basePath = rtrim($basePath, '/');
    }
    
    public function addRoute($method, $pattern, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action
        ];
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $this->getCurrentPath();
        
        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $method, $path)) {
                return $this->executeRoute($route, $path);
            }
        }
        
        // Route non trouvée
        $this->handle404();
    }
    
    private function getCurrentPath() {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Supprimer le basePath si défini
        if ($this->basePath && strpos($path, $this->basePath) === 0) {
            $path = substr($path, strlen($this->basePath));
        }
        
        return $path ?: '/';
    }
    
    private function matchRoute($route, $method, $path) {
        if ($route['method'] !== $method) {
            return false;
        }
        
        $pattern = $route['pattern'];
        $pattern = str_replace('{id}', '(\d+)', $pattern);
        $pattern = str_replace('{slug}', '([a-zA-Z0-9\-_]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';
        
        return preg_match($pattern, $path);
    }
    
    private function executeRoute($route, $path) {
        try {
            // Extraire les paramètres
            $pattern = $route['pattern'];
            $pattern = str_replace('{id}', '(\d+)', $pattern);
            $pattern = str_replace('{slug}', '([a-zA-Z0-9\-_]+)', $pattern);
            $pattern = '#^' . $pattern . '$#';
            
            preg_match($pattern, $path, $matches);
            $params = array_slice($matches, 1);
            
            // Créer le contrôleur
            $controllerClass = $route['controller'];
            if (!class_exists($controllerClass)) {
                throw new Exception("Contrôleur non trouvé: $controllerClass");
            }
            
            $controller = new $controllerClass();
            $action = $route['action'];
            
            if (!method_exists($controller, $action)) {
                throw new Exception("Action non trouvée: $controllerClass->$action");
            }
            
            // Appeler l'action avec les paramètres
            return call_user_func_array([$controller, $action], $params);
            
        } catch (Exception $e) {
            error_log("Erreur de routage: " . $e->getMessage());
            $this->handle404();
        }
    }
    
    private function handle404() {
        http_response_code(404);
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Page non trouvée</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body>
            <div class='container mt-5 text-center'>
                <h1 class='display-1'>404</h1>
                <h2>Page non trouvée</h2>
                <p>La page que vous recherchez n'existe pas.</p>
                <a href='/tasks' class='btn btn-primary'>Retour à l'accueil</a>
            </div>
        </body>
        </html>";
    }
}?>