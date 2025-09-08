<?php
// =============================================================================
// VUE SIMPLIFIÉE DES TÂCHES (views/tasks/index.php)
// =============================================================================
?>

<?php if (isset($_GET['message'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill"></i>
    <?php
    switch ($_GET['message']) {
        case 'created': echo 'Tâche créée avec succès !'; break;
        case 'updated': echo 'Tâche mise à jour !'; break;
        case 'deleted': echo 'Tâche supprimée !'; break;
        case 'toggled': echo 'Statut modifié !'; break;
        default: echo 'Action réussie !';
    }
    ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="alert alert-danger" role="alert">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Mes Tâches</h3>
    <a href="/todo-app/tasks/create" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nouvelle Tâche
    </a>
</div>

<?php if (empty($tasks)): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-clipboard-x display-1 text-muted"></i>
        <h4 class="mt-3">Aucune tâche trouvée</h4>
        <p class="text-muted">Commencez par créer votre première tâche !</p>
        <a href="/todo-app/tasks/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Créer une tâche
        </a>
    </div>
</div>
<?php else: ?>

<div class="row">
    <?php foreach ($tasks as $task): ?>
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <?php if ($task['completed']): ?>
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span class="text-decoration-line-through"><?= htmlspecialchars($task['title']) ?></span>
                    <?php else: ?>
                        <i class="bi bi-circle text-muted"></i>
                        <strong><?= htmlspecialchars($task['title']) ?></strong>
                    <?php endif; ?>
                </div>
                
                <span class="badge bg-<?php
                    echo $task['priority'] === 'high' ? 'danger' : 
                        ($task['priority'] === 'medium' ? 'warning' : 'success');
                ?>">
                    <?php
                    echo $task['priority'] === 'high' ? 'Élevée' : 
                        ($task['priority'] === 'medium' ? 'Moyenne' : 'Faible');
                    ?>
                </span>
            </div>
            
            <div class="card-body">
                <?php if ($task['description']): ?>
                <p><?= htmlspecialchars($task['description']) ?></p>
                <?php endif; ?>
                
                <?php if ($task['category']): ?>
                <p><span class="badge bg-info"><?= htmlspecialchars($task['category']) ?></span></p>
                <?php endif; ?>
                
                <?php if ($task['due_date']): ?>
                <p><small class="text-muted">
                    Échéance: <?= date('d/m/Y', strtotime($task['due_date'])) ?>
                    <?php if (strtotime($task['due_date']) < time() && !$task['completed']): ?>
                        <span class="text-danger">⚠️ En retard</span>
                    <?php endif; ?>
                </small></p>
                <?php endif; ?>
            </div>
            
            <div class="card-footer">
                <div class="btn-group w-100">
                    <a href="/todo-app/tasks/toggle/<?= $task['id'] ?>" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-<?= $task['completed'] ? 'arrow-clockwise' : 'check' ?>"></i>
                        <?= $task['completed'] ? 'Réactiver' : 'Terminer' ?>
                    </a>
                    
                    <a href="/todo-app/tasks/edit/<?= $task['id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    
                    <a href="/todo-app/tasks/delete/<?= $task['id'] ?>" 
                       class="btn btn-outline-danger btn-sm"
                       onclick="return confirm('Supprimer cette tâche ?')">
                        <i class="bi bi-trash"></i> Supprimer
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>