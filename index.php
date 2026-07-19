<?php
// =============================================================================
// INDEX.PHP CORRIGÉ POUR XAMPP
// =============================================================================

// Configuration des erreurs pour débugger
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclusion de la configuration
require_once 'config/database.php';

// Autoloader simple
spl_autoload_register(function ($class) {
    $paths = [
        'classes/' . $class . '.php',
        'models/' . $class . '.php',
        'controllers/' . $class . '.php'
    ];
    
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Fonction pour débugger
function debug($message) {
    error_log("DEBUG: " . $message);
}

// Détection du chemin de base pour XAMPP
$scriptName = $_SERVER['SCRIPT_NAME'];
$basePath = dirname($scriptName);
if ($basePath === '/') {
    $basePath = '';
}

debug("Script: $scriptName, Base: $basePath");

// Création du routeur avec le bon chemin de base
$router = new Router($basePath);

// Routes principales (sans le chemin de base)
$router->addRoute('GET', '/', 'DashboardController', 'index');
$router->addRoute('GET', '/dashboard', 'DashboardController', 'index');

// Routes pour les tâches
$router->addRoute('GET', '/tasks', 'TaskController', 'index');
$router->addRoute('GET', '/tasks/create', 'TaskController', 'create');
$router->addRoute('POST', '/tasks/create', 'TaskController', 'create');
$router->addRoute('GET', '/tasks/edit/{id}', 'TaskController', 'edit');
$router->addRoute('POST', '/tasks/edit/{id}', 'TaskController', 'edit');
$router->addRoute('GET', '/tasks/delete/{id}', 'TaskController', 'delete');
$router->addRoute('GET', '/tasks/toggle/{id}', 'TaskController', 'toggle');

// Route pour la recherche AJAX
$router->addRoute('GET', '/api/tasks/search', 'TaskController', 'search');

// Test de connexion à la base de données
try {
    $db = Database::getInstance()->getConnection();
    debug("Connexion DB OK");
} catch (Exception $e) {
    debug("Erreur DB: " . $e->getMessage());
    die("Erreur de base de données. Vérifiez votre configuration MySQL dans XAMPP.");
}

// Démarrage de l'application
try {
    debug("Démarrage du routeur...");
    $router->dispatch();
} catch (Exception $e) {
    debug("Erreur application: " . $e->getMessage());
    
    // Affichage de l'erreur en mode développement
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Erreur de développement</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head>
    <body>
        <div class='container mt-5'>
            <div class='alert alert-danger'>
                <h4>Erreur de développement</h4>
                <p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
                <p><strong>Fichier:</strong> " . htmlspecialchars($e->getFile()) . "</p>
                <p><strong>Ligne:</strong> " . $e->getLine() . "</p>
                <hr>
                <h5>Variables de débogage:</h5>
                <p><strong>REQUEST_URI:</strong> " . htmlspecialchars($_SERVER['REQUEST_URI']) . "</p>
                <p><strong>SCRIPT_NAME:</strong> " . htmlspecialchars($_SERVER['SCRIPT_NAME']) . "</p>
                <p><strong>Base Path calculé:</strong> " . htmlspecialchars($basePath) . "</p>
            </div>
            <a href='.' class='btn btn-primary'>Réessayer</a>
        </div>
    </body>
    </html>";
}

// =============================================================================
// ROUTEUR CORRIGÉ POUR XAMPP
// =============================================================================

class Router {
    private $routes = [];
    private $basePath = '';
    
    public function __construct($basePath = '') {
        $this->basePath = rtrim($basePath, '/');
        debug("Router basePath: '{$this->basePath}'");
    }
    
    public function addRoute($method, $pattern, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action
        ];
        debug("Route ajoutée: $method $pattern -> $controller::$action");
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $this->getCurrentPath();
        
        debug("Dispatch: $method $path");
        
        foreach ($this->routes as $route) {
            debug("Test route: {$route['method']} {$route['pattern']}");
            
            if ($this->matchRoute($route, $method, $path)) {
                debug("Route trouvée: {$route['pattern']}");
                return $this->executeRoute($route, $path);
            }
        }
        
        debug("Aucune route trouvée pour: $method $path");
        $this->handle404();
    }
    
    private function getCurrentPath() {
        $requestUri = $_SERVER['REQUEST_URI'];
        $path = parse_url($requestUri, PHP_URL_PATH);
        
        debug("URI originale: $requestUri");
        debug("Path parsée: $path");
        
        // Supprimer le basePath si défini
        if ($this->basePath && strpos($path, $this->basePath) === 0) {
            $path = substr($path, strlen($this->basePath));
            debug("Path après basePath: $path");
        }
        
        $path = $path ?: '/';
        debug("Path finale: $path");
        
        return $path;
    }
    
    private function matchRoute($route, $method, $path) {
        if ($route['method'] !== $method) {
            return false;
        }
        
        $pattern = $route['pattern'];
        $pattern = str_replace('{id}', '(\d+)', $pattern);
        $pattern = '#^' . $pattern . '$#';
        
        $match = preg_match($pattern, $path);
        debug("Pattern: $pattern vs Path: $path = " . ($match ? 'MATCH' : 'NO MATCH'));
        
        return $match;
    }
    
    private function executeRoute($route, $path) {
        try {
            debug("Exécution de la route...");
            
            // Extraire les paramètres
            $pattern = $route['pattern'];
            $pattern = str_replace('{id}', '(\d+)', $pattern);
            $pattern = '#^' . $pattern . '$#';
            
            preg_match($pattern, $path, $matches);
            $params = array_slice($matches, 1);
            
            debug("Paramètres extraits: " . json_encode($params));
            
            // Créer le contrôleur
            $controllerClass = $route['controller'];
            debug("Création du contrôleur: $controllerClass");
            
            if (!class_exists($controllerClass)) {
                throw new Exception("Contrôleur non trouvé: $controllerClass");
            }
            
            $controller = new $controllerClass();
            $action = $route['action'];
            
            debug("Appel de l'action: $action");
            
            if (!method_exists($controller, $action)) {
                throw new Exception("Action non trouvée: $controllerClass->$action");
            }
            
            // Appeler l'action avec les paramètres
            return call_user_func_array([$controller, $action], $params);
            
        } catch (Exception $e) {
            debug("Erreur exécution route: " . $e->getMessage());
            throw $e;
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
                <p><strong>URL demandée:</strong> " . htmlspecialchars($_SERVER['REQUEST_URI']) . "</p>
                <a href='{$this->basePath}/' class='btn btn-primary'>Retour à l'accueil</a>
            </div>
        </body>
        </html>";
    }
}