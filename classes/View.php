
<?php
// =============================================================================
// CLASSE VIEW SIMPLIFIÉE (classes/View.php)
// =============================================================================

class View {
    private $viewsPath;
    
    public function __construct($viewsPath = 'views/') {
        $this->viewsPath = $viewsPath;
    }
    
    public function render($template, $data = []) {
        try {
            // Vérifier si le template existe
            $templatePath = $this->viewsPath . $template . '.php';
            
            if (!file_exists($templatePath)) {
                // Si le template n'existe pas, afficher une erreur
                $this->renderError("Template non trouvé: $template");
                return;
            }
            
            // Extraire les données
            extract($data);
            
            // Capturer le contenu
            ob_start();
            include $templatePath;
            $content = ob_get_clean();
            
            // Inclure le layout
            $layoutPath = $this->viewsPath . 'layout.php';
            if (file_exists($layoutPath)) {
                include $layoutPath;
            } else {
                echo $content;
            }
            
        } catch (Exception $e) {
            $this->renderError("Erreur de rendu: " . $e->getMessage());
        }
    }
    
    private function renderError($message) {
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Erreur de vue</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body>
            <div class='container mt-5'>
                <div class='alert alert-danger'>
                    <h4>Erreur de vue</h4>
                    <p>" . htmlspecialchars($message) . "</p>
                    <a href='/' class='btn btn-primary'>Retour à l'accueil</a>
                </div>
            </div>
        </body>
        </html>";
    }
}
