<?php
// =============================================================================
// VUE CRÉATION (views/tasks/create.php)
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
                <h5><i class="bi bi-plus-circle"></i> Créer une nouvelle tâche</h5>
            </div>
            
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Titre *</label>
                        <input type="text" 
                               class="form-control" 
                               name="title" 
                               value="<?= htmlspecialchars($post_data['title'] ?? '') ?>"
                               required
                               placeholder="Titre de la tâche">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" 
                                  name="description" 
                                  rows="3"
                                  placeholder="Description (optionnelle)"><?= htmlspecialchars($post_data['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Priorité *</label>
                            <select class="form-select" name="priority" required>
                                <option value="">Choisir...</option>
                                <option value="low" <?= ($post_data['priority'] ?? '') === 'low' ? 'selected' : '' ?>>
                                    🟢 Faible
                                </option>
                                <option value="medium" <?= ($post_data['priority'] ?? 'medium') === 'medium' ? 'selected' : '' ?>>
                                    🟡 Moyenne
                                </option>
                                <option value="high" <?= ($post_data['priority'] ?? '') === 'high' ? 'selected' : '' ?>>
                                    🔴 Élevée
                                </option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Catégorie</label>
                            <select class="form-select" name="category">
                                <option value="">Aucune</option>
                                <option value="Travail" <?= ($post_data['category'] ?? '') === 'Travail' ? 'selected' : '' ?>>💼 Travail</option>
                                <option value="Personnel" <?= ($post_data['category'] ?? '') === 'Personnel' ? 'selected' : '' ?>>🏠 Personnel</option>
                                <option value="Éducation" <?= ($post_data['category'] ?? '') === 'Éducation' ? 'selected' : '' ?>>📚 Éducation</option>
                                <option value="Santé" <?= ($post_data['category'] ?? '') === 'Santé' ? 'selected' : '' ?>>⚕️ Santé</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date d'échéance</label>
                        <input type="date" 
                               class="form-control" 
                               name="due_date" 
                               value="<?= htmlspecialchars($post_data['due_date'] ?? '') ?>"
                               min="<?= date('Y-m-d') ?>">
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" name="completed" value="1">
                        <label class="form-check-label">Marquer comme terminée</label>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="/todo-app/tasks" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-success">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
?>