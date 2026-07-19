<?php
// =============================================================================
// CORRECTION DU LAYOUT (views/layout.php) - VERSION COMPLÈTE
// =============================================================================

/*
Remplace TOUT le contenu de views/layout.php par ceci :
*/
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Todo App') ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    
    <!-- Chart.js pour les graphiques -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            margin: 2px 0;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }
        
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stat-card.success {
            background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
        }
        
        .stat-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stat-card.danger {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR CORRIGÉE -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4><i class="bi bi-check-circle"></i> TodoApp</h4>
                        <small>Gestion de tâches</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>" 
                               href="/todo-app/dashboard">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'tasks') !== false && strpos($_SERVER['REQUEST_URI'], 'create') === false && strpos($_SERVER['REQUEST_URI'], 'edit') === false) ? 'active' : '' ?>" 
                               href="/todo-app/tasks">
                                <i class="bi bi-list-check"></i> Mes Tâches
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'create') !== false ? 'active' : '' ?>" 
                               href="/todo-app/tasks/create">
                                <i class="bi bi-plus-circle"></i> Nouvelle Tâche
                            </a>
                        </li>
                        
                        <hr class="text-white">
                        
                        <li class="nav-item">
                            <a class="nav-link" href="/todo-app/tasks?filter=high">
                                <i class="bi bi-exclamation-triangle text-danger"></i> Priorité Élevée
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="/todo-app/tasks?filter=overdue">
                                <i class="bi bi-clock text-warning"></i> En Retard
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="/todo-app/tasks?filter=completed">
                                <i class="bi bi-check-all text-success"></i> Terminées
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- CONTENU PRINCIPAL -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- En-tête -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?= htmlspecialchars($title ?? 'TodoApp') ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="location.reload()">
                                <i class="bi bi-arrow-clockwise"></i> Actualiser
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Contenu de la page -->
                <?= $content ?>
            </main>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personnalisés -->
    <script>
        // Confirmation de suppression
        function confirmDelete(taskTitle) {
            return confirm(`Êtes-vous sûr de vouloir supprimer la tâche "${taskTitle}" ?`);
        }
    </script>
</body>
</html>