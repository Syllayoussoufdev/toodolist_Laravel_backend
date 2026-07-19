<?php
// =============================================================================
// CONTRÔLEUR DE BASE AMÉLIORÉ (controllers/BaseController.php)
// =============================================================================

class BaseController {
    protected $view;
    
    public function __construct() {
        $this->view = new View();
    }
    
    protected function redirect($url, $message = null) {
        if ($message) {
            $url .= (strpos($url, '?') !== false ? '&' : '?') . 'message=' . urlencode($message);
        }
        header("Location: $url");
        exit;
    }
    
    protected function redirectWithError($url, $error = null) {
        if ($error) {
            $url .= (strpos($url, '?') !== false ? '&' : '?') . 'error=' . urlencode($error);
        }
        header("Location: $url");
        exit;
    }
    
    protected function error404() {
        http_response_code(404);
        $this->view->render('errors/404', ['title' => 'Page non trouvée']);
    }
    
    protected function getCurrentUrl() {
        return $_SERVER['REQUEST_URI'];
    }
    
    protected function isActiveRoute($route) {
        return strpos($this->getCurrentUrl(), $route) !== false;
    }
}

