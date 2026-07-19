<?php
// ÉTAPE 3 : MODÈLE TASK AMÉLIORÉ (models/Task.php)
// =============================================================================

class Task {
    private $id;
    private $title;
    private $description;
    private $priority; // Nouveau : priorité (low, medium, high)
    private $category; // Nouveau : catégorie
    private $completed;
    private $due_date; // Nouveau : date d'échéance
    private $created_at;
    private $updated_at;
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // =============================================================================
    // GETTERS
    // =============================================================================
    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getDescription() { return $this->description; }
    public function getPriority() { return $this->priority; }
    public function getCategory() { return $this->category; }
    public function isCompleted() { return $this->completed == 1; }
    public function getDueDate() { return $this->due_date; }
    public function getCreatedAt() { return $this->created_at; }
    public function getUpdatedAt() { return $this->updated_at; }
    
    // =============================================================================
    // SETTERS
    // =============================================================================
    public function setTitle($title) { $this->title = trim($title); }
    public function setDescription($description) { $this->description = trim($description); }
    public function setPriority($priority) { $this->priority = $priority; }
    public function setCategory($category) { $this->category = trim($category); }
    public function setCompleted($completed) { $this->completed = $completed ? 1 : 0; }
    public function setDueDate($due_date) { $this->due_date = $due_date; }
    
    // =============================================================================
    // MÉTHODES DE BASE DE DONNÉES
    // =============================================================================
    
    public function findAll($filter = []) {
        $sql = "SELECT * FROM tasks WHERE 1=1";
        $params = [];
        
        // Filtres optionnels
        if (!empty($filter['category'])) {
            $sql .= " AND category = ?";
            $params[] = $filter['category'];
        }
        
        if (!empty($filter['priority'])) {
            $sql .= " AND priority = ?";
            $params[] = $filter['priority'];
        }
        
        if (isset($filter['completed'])) {
            $sql .= " AND completed = ?";
            $params[] = $filter['completed'];
        }
        
        $sql .= " ORDER BY 
                    CASE priority 
                        WHEN 'high' THEN 1 
                        WHEN 'medium' THEN 2 
                        WHEN 'low' THEN 3 
                    END,
                    due_date ASC,
                    created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function findById($id) {
        $sql = "SELECT * FROM tasks WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        
        if ($data) {
            $this->id = $data['id'];
            $this->title = $data['title'];
            $this->description = $data['description'];
            $this->priority = $data['priority'];
            $this->category = $data['category'];
            $this->completed = $data['completed'];
            $this->due_date = $data['due_date'];
            $this->created_at = $data['created_at'];
            $this->updated_at = $data['updated_at'];
            return $this;
        }
        return null;
    }
    
    public function save() {
        if ($this->id) {
            // Mise à jour
            $sql = "UPDATE tasks SET 
                        title = ?, description = ?, priority = ?, 
                        category = ?, completed = ?, due_date = ?,
                        updated_at = NOW() 
                    WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $this->title, $this->description, $this->priority,
                $this->category, $this->completed, $this->due_date, $this->id
            ]);
        } else {
            // Création
            $sql = "INSERT INTO tasks (title, description, priority, category, completed, due_date) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute([
                $this->title, $this->description, $this->priority,
                $this->category, $this->completed, $this->due_date
            ])) {
                $this->id = $this->db->lastInsertId();
                return true;
            }
            return false;
        }
    }
    
    public function delete() {
        if ($this->id) {
            $sql = "DELETE FROM tasks WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$this->id]);
        }
        return false;
    }
    
    // =============================================================================
    // MÉTHODES UTILITAIRES
    // =============================================================================
    
    public function isValid() {
        return !empty($this->title) && strlen($this->title) >= 3;
    }
    
    public function getPriorityBadge() {
        $badges = [
            'low' => 'success',
            'medium' => 'warning', 
            'high' => 'danger'
        ];
        return $badges[$this->priority] ?? 'secondary';
    }
    
    public function getPriorityText() {
        $texts = [
            'low' => 'Faible',
            'medium' => 'Moyenne',
            'high' => 'Élevée'
        ];
        return $texts[$this->priority] ?? 'Inconnue';
    }
    
    public function isOverdue() {
        if (!$this->due_date || $this->completed) return false;
        return strtotime($this->due_date) < time();
    }
    
    public function getFormattedDueDate() {
        if (!$this->due_date) return null;
        return date('d/m/Y', strtotime($this->due_date));
    }
    
    // =============================================================================
    // MÉTHODES STATISTIQUES
    // =============================================================================
    
    public function getStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(completed) as completed,
                    SUM(CASE WHEN completed = 0 THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN priority = 'high' AND completed = 0 THEN 1 ELSE 0 END) as high_priority_pending,
                    SUM(CASE WHEN due_date < CURDATE() AND completed = 0 THEN 1 ELSE 0 END) as overdue
                FROM tasks";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function getStatsByCategory() {
        $sql = "SELECT 
                    category,
                    COUNT(*) as total,
                    SUM(completed) as completed,
                    SUM(CASE WHEN completed = 0 THEN 1 ELSE 0 END) as pending
                FROM tasks 
                WHERE category IS NOT NULL AND category != ''
                GROUP BY category
                ORDER BY total DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getStatsByPriority() {
        $sql = "SELECT 
                    priority,
                    COUNT(*) as total,
                    SUM(completed) as completed,
                    SUM(CASE WHEN completed = 0 THEN 1 ELSE 0 END) as pending
                FROM tasks 
                GROUP BY priority
                ORDER BY 
                    CASE priority 
                        WHEN 'high' THEN 1 
                        WHEN 'medium' THEN 2 
                        WHEN 'low' THEN 3 
                    END";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>