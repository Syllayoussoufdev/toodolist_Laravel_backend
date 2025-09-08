<?php
// =============================================================================
// VUE MODIFICATION (views/tasks/edit.php)
// =============================================================================
?>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <h5>Erreurs détectées:</h5>
    <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-pencil"></i> Modifier la tâche</h5>
            </div>
            
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Titre *</label>
                        <input type="text" 
                               class="form-control" 
                               name="title" 
                               value="<?= htmlspecialchars($task->getTitle()) ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" 
                                  name="description" 
                                  rows="3"><?= htmlspecialchars($task->getDescription()) ?></textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Priorité *</label>
                            <select class="form-select" name="priority" required>
                                <option value="low" <?= $task->getPriority() === 'low' ? 'selected' : '' ?>>🟢 Faible</option>
                                <option value="medium" <?= $task->getPriority() === 'medium' ? 'selected' : '' ?>>🟡 Moyenne</option>
                                <option value="high" <?= $task->getPriority() === 'high' ? 'selected' : '' ?>>🔴 Élevée</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Catégorie</label>
                            <select class="form-select" name="category">
                                <option value="">Aucune</option>
                                <option value="Travail" <?= $task->getCategory() === 'Travail' ? 'selected' : '' ?>>💼 Travail</option>
                                <option value="Personnel" <?= $task->getCategory() === 'Personnel' ? 'selected' : '' ?>>🏠 Personnel</option>
                                <option value="Éducation" <?= $task->getCategory() === 'Éducation' ? 'selected' : '' ?>>📚 Éducation</option>
                                <option value="Santé" <?= $task->getCategory() === 'Santé' ? 'selected' : '' ?>>⚕️ Santé</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date d'échéance</label>
                        <input type="date" 
                               class="form-control" 
                               name="due_date" 
                               value="<?= $task->getDueDate() ?>">
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" 
                               class="form-check-input" 
                               name="completed" 
                               value="1"
                               <?= $task->isCompleted() ? 'checked' : '' ?>>
                        <label class="form-check-label">
                            Tâche terminée
                        </label>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="/todo-app/tasks" class="btn btn-secondary">Retour</a>
                        <div>
                            <a href="/todo-app/tasks/delete/<?= $task->getId() ?>" 
                               class="btn btn-danger me-2"
                               onclick="return confirm('Supprimer cette tâche ?')">
                                Supprimer
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Sauvegarder
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>