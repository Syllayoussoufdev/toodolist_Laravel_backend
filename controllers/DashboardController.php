<?php
// =============================================================================
// CONTRÔLEUR DASHBOARD MANQUANT (controllers/DashboardController.php)
// =============================================================================

class DashboardController extends BaseController {
    private $taskModel;
    
    public function __construct() {
        parent::__construct();
        $this->taskModel = new Task();
    }
    
    public function index() {
        try {
            // Statistiques générales
            $stats = $this->taskModel->getStats();
            
            // Statistiques par catégorie
            $categoryStats = $this->taskModel->getStatsByCategory();
            
            // Statistiques par priorité
            $priorityStats = $this->taskModel->getStatsByPriority();
            
            // Tâches récentes (dernières 5)
            $allTasks = $this->taskModel->findAll();
            $recentTasks = array_slice($allTasks, 0, 5);
            
            // Tâches en retard
            $overdueTasks = array_filter($allTasks, function($task) {
                return $task['due_date'] && 
                       strtotime($task['due_date']) < time() && 
                       !$task['completed'];
            });
            
            // Tâches prioritaires non terminées
            $highPriorityTasks = array_filter($allTasks, function($task) {
                return $task['priority'] === 'high' && !$task['completed'];
            });
            
            $this->view->render('dashboard/index', [
                'title' => 'Dashboard - Vue d\'ensemble',
                'stats' => $stats,
                'categoryStats' => $categoryStats,
                'priorityStats' => $priorityStats,
                'recentTasks' => $recentTasks,
                'overdueTasks' => $overdueTasks,
                'highPriorityTasks' => $highPriorityTasks
            ]);
            
        } catch (Exception $e) {
            // En cas d'erreur, afficher un dashboard minimal
            $this->view->render('dashboard/index', [
                'title' => 'Dashboard - Vue d\'ensemble',
                'stats' => ['total' => 0, 'completed' => 0, 'pending' => 0, 'overdue' => 0],
                'categoryStats' => [],
                'priorityStats' => [],
                'recentTasks' => [],
                'overdueTasks' => [],
                'highPriorityTasks' => [],
                'error' => $e->getMessage()
            ]);
        }
    }
}
?>