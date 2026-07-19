<?php
// =============================================================================
// CONTRÔLEUR DES TÂCHES SIMPLIFIÉ (controllers/TaskController.php)
// =============================================================================

class TaskController extends BaseController {
    private $taskModel;
    
    public function __construct() {
        parent::__construct();
        $this->taskModel = new Task();
    }
    
    public function index() {
        try {
            // Construction des filtres depuis l'URL
            $filters = [];
            
            if (!empty($_GET['category'])) {
                $filters['category'] = $_GET['category'];
            }
            
            if (!empty($_GET['priority'])) {
                $filters['priority'] = $_GET['priority'];
            }
            
            // Gestion des statuts
            if (!empty($_GET['status'])) {
                switch ($_GET['status']) {
                    case 'completed':
                        $filters['completed'] = 1;
                        break;
                    case 'pending':
                        $filters['completed'] = 0;
                        break;
                }
            }
            
            // Filtres rapides
            if (!empty($_GET['filter'])) {
                switch ($_GET['filter']) {
                    case 'high':
                        $filters['priority'] = 'high';
                        $filters['completed'] = 0;
                        break;
                    case 'completed':
                        $filters['completed'] = 1;
                        break;
                    case 'overdue':
                        $filters['completed'] = 0;
                        break;
                }
            }
            
            // Récupération des tâches
            $allTasks = $this->taskModel->findAll($filters);
            
            // Filtre spécial pour les tâches en retard
            if (!empty($_GET['filter']) && $_GET['filter'] === 'overdue') {
                $allTasks = array_filter($allTasks, function($task) {
                    return $task['due_date'] && strtotime($task['due_date']) < time();
                });
            }
            
            $this->view->render('tasks/index', [
                'title' => 'Mes Tâches (' . count($allTasks) . ')',
                'tasks' => $allTasks
            ]);
            
        } catch (Exception $e) {
            $this->view->render('tasks/index', [
                'title' => 'Mes Tâches',
                'tasks' => [],
                'error' => 'Erreur lors du chargement des tâches: ' . $e->getMessage()
            ]);
        }
    }
    
    public function create() {
        $errors = [];
        $postData = [];
        
        if ($_POST) {
            try {
                $postData = $_POST;
                
                // Validation de base
                if (empty($_POST['title'])) {
                    $errors[] = "Le titre est obligatoire";
                } elseif (strlen(trim($_POST['title'])) < 3) {
                    $errors[] = "Le titre doit contenir au moins 3 caractères";
                }
                
                if (empty($_POST['priority']) || !in_array($_POST['priority'], ['low', 'medium', 'high'])) {
                    $errors[] = "Veuillez sélectionner une priorité valide";
                }
                
                // Validation de la date
                if (!empty($_POST['due_date']) && strtotime($_POST['due_date']) < strtotime('today')) {
                    $errors[] = "La date d'échéance ne peut pas être dans le passé";
                }
                
                // Si pas d'erreurs, créer la tâche
                if (empty($errors)) {
                    $newTask = new Task();
                    $newTask->setTitle($_POST['title']);
                    $newTask->setDescription($_POST['description'] ?? '');
                    $newTask->setPriority($_POST['priority']);
                    $newTask->setCategory($_POST['category'] ?? '');
                    $newTask->setCompleted(isset($_POST['completed']));
                    
                    if (!empty($_POST['due_date'])) {
                        $newTask->setDueDate($_POST['due_date']);
                    }
                    
                    if ($newTask->save()) {
                        $this->redirect('/tasks?message=created');
                    } else {
                        $errors[] = "Erreur lors de la sauvegarde";
                    }
                }
                
            } catch (Exception $e) {
                $errors[] = "Erreur: " . $e->getMessage();
            }
        }
        
        $this->view->render('tasks/create', [
            'title' => 'Créer une Tâche',
            'errors' => $errors,
            'post_data' => $postData
        ]);
    }
    
    public function edit($id) {
        try {
            if (!$id || !is_numeric($id)) {
                return $this->error404();
            }
            
            $task = $this->taskModel->findById($id);
            if (!$task) {
                return $this->error404();
            }
            
            $errors = [];
            
            if ($_POST) {
                // Validation
                if (empty($_POST['title'])) {
                    $errors[] = "Le titre est obligatoire";
                } elseif (strlen(trim($_POST['title'])) < 3) {
                    $errors[] = "Le titre doit contenir au moins 3 caractères";
                }
                
                if (empty($_POST['priority']) || !in_array($_POST['priority'], ['low', 'medium', 'high'])) {
                    $errors[] = "Veuillez sélectionner une priorité valide";
                }
                
                // Si pas d'erreurs, mettre à jour
                if (empty($errors)) {
                    $task->setTitle($_POST['title']);
                    $task->setDescription($_POST['description'] ?? '');
                    $task->setPriority($_POST['priority']);
                    $task->setCategory($_POST['category'] ?? '');
                    $task->setCompleted(isset($_POST['completed']));
                    $task->setDueDate($_POST['due_date'] ?? null);
                    
                    if ($task->save()) {
                        $this->redirect('/tasks?message=updated');
                    } else {
                        $errors[] = "Erreur lors de la mise à jour";
                    }
                }
            }
            
            $this->view->render('tasks/edit', [
                'title' => 'Modifier la Tâche',
                'task' => $task,
                'errors' => $errors
            ]);
            
        } catch (Exception $e) {
            $this->redirectWithError('/tasks', 'Erreur: ' . $e->getMessage());
        }
    }
    
    public function delete($id) {
        try {
            if (!$id || !is_numeric($id)) {
                return $this->redirectWithError('/tasks', 'ID invalide');
            }
            
            $task = $this->taskModel->findById($id);
            if (!$task) {
                return $this->redirectWithError('/tasks', 'Tâche introuvable');
            }
            
            if ($task->delete()) {
                $this->redirect('/tasks?message=deleted');
            } else {
                $this->redirectWithError('/tasks', 'Erreur lors de la suppression');
            }
            
        } catch (Exception $e) {
            $this->redirectWithError('/tasks', 'Erreur: ' . $e->getMessage());
        }
    }
    
    public function toggle($id) {
        try {
            if (!$id || !is_numeric($id)) {
                return $this->redirectWithError('/tasks', 'ID invalide');
            }
            
            $task = $this->taskModel->findById($id);
            if (!$task) {
                return $this->redirectWithError('/tasks', 'Tâche introuvable');
            }
            
            // Inverser le statut
            $task->setCompleted(!$task->isCompleted());
            
            if ($task->save()) {
                $this->redirect('/tasks?message=toggled');
            } else {
                $this->redirectWithError('/tasks', 'Erreur lors de la modification');
            }
            
        } catch (Exception $e) {
            $this->redirectWithError('/tasks', 'Erreur: ' . $e->getMessage());
        }
    }
}
?>