
<?php
// =============================================================================
// FICHIER : views/dashboard/index.php
// =============================================================================

// Affichage d'erreur en mode debug si problème
if (isset($error)): ?>
<div class="alert alert-warning">
    <strong>Mode débogage:</strong> <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<!-- ALERTES -->
<?php if (!empty($overdueTasks)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <strong>Attention !</strong> Vous avez <?= count($overdueTasks) ?> tâche(s) en retard.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (!empty($highPriorityTasks)): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-circle-fill"></i>
    <strong>Info :</strong> <?= count($highPriorityTasks) ?> tâche(s) de priorité élevée en attente.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- STATISTIQUES PRINCIPALES -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="bi bi-list-task fs-1"></i>
                <h3 class="card-title"><?= $stats['total'] ?? 0 ?></h3>
                <p class="card-text">Total des tâches</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card success">
            <div class="card-body text-center">
                <i class="bi bi-check-circle fs-1"></i>
                <h3 class="card-title"><?= $stats['completed'] ?? 0 ?></h3>
                <p class="card-text">Terminées</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card warning">
            <div class="card-body text-center">
                <i class="bi bi-clock fs-1"></i>
                <h3 class="card-title"><?= $stats['pending'] ?? 0 ?></h3>
                <p class="card-text">En attente</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card danger">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-triangle fs-1"></i>
                <h3 class="card-title"><?= $stats['overdue'] ?? 0 ?></h3>
                <p class="card-text">En retard</p>
            </div>
        </div>
    </div>
</div>

<!-- GRAPHIQUE DE PROGRESSION -->
<div class="row mb-4">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-pie-chart"></i> Progression Globale</h5>
            </div>
            <div class="card-body">
                <canvas id="progressChart" height="200"></canvas>
            </div>
        </div>
    </div>
    
    <!-- GRAPHIQUE PAR PRIORITÉ -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-bar-chart"></i> Répartition par Priorité</h5>
            </div>
            <div class="card-body">
                <canvas id="priorityChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ACTIONS RAPIDES -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-lightning"></i> Actions rapides</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-2">
                        <a href="?page=tasks&action=create" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-plus-circle"></i><br>
                            Nouvelle Tâche
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="?page=tasks" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-list-check"></i><br>
                            Voir toutes
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="?page=tasks&filter=high" class="btn btn-danger btn-lg w-100">
                            <i class="bi bi-exclamation-triangle"></i><br>
                            Priorité élevée
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="?page=tasks&filter=overdue" class="btn btn-warning btn-lg w-100">
                            <i class="bi bi-clock"></i><br>
                            En retard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- TÂCHES EN RETARD -->
    <?php if (!empty($overdueTasks)): ?>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5><i class="bi bi-exclamation-triangle"></i> Tâches en Retard (<?= count($overdueTasks) ?>)</h5>
            </div>
            <div class="card-body">
                <?php foreach (array_slice($overdueTasks, 0, 5) as $task): ?>
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= htmlspecialchars($task['title']) ?></strong>
                            <br><small class="text-muted">Échéance : <?= date('d/m/Y', strtotime($task['due_date'])) ?></small>
                        </div>
                        <div>
                            <span class="badge bg-<?= $task['priority'] === 'high' ? 'danger' : ($task['priority'] === 'medium' ? 'warning' : 'success') ?>">
                                <?= ucfirst($task['priority']) ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (count($overdueTasks) > 5): ?>
                <div class="text-center">
                    <a href="?page=tasks&filter=overdue" class="btn btn-outline-danger btn-sm">
                        Voir toutes les tâches en retard
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- TÂCHES PRIORITAIRES -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-warning">
                <h5><i class="bi bi-star"></i> Tâches Prioritaires (<?= count($highPriorityTasks ?? []) ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($highPriorityTasks)): ?>
                    <p class="text-muted">Aucune tâche prioritaire en attente</p>
                <?php else: ?>
                    <?php foreach (array_slice($highPriorityTasks, 0, 5) as $task): ?>
                    <div class="border-bottom pb-2 mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= htmlspecialchars($task['title']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($task['category'] ?? 'Sans catégorie') ?></small>
                            </div>
                            <div>
                                <a href="?page=tasks&action=toggle&id=<?= $task['id'] ?>" class="btn btn-sm btn-success">
                                    <i class="bi bi-check"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (count($highPriorityTasks) > 5): ?>
                    <div class="text-center">
                        <a href="?page=tasks&filter=high" class="btn btn-outline-warning btn-sm">
                            Voir toutes les tâches prioritaires
                        </a>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- STATISTIQUES PAR CATÉGORIE -->
<?php if (!empty($categoryStats)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-tags"></i> Répartition par Catégorie</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($categoryStats as $stat): ?>
                    <div class="col-md-3 mb-3">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <h5><?= htmlspecialchars($stat['category']) ?></h5>
                                <p class="mb-1">Total: <strong><?= $stat['total'] ?></strong></p>
                                <p class="mb-1 text-success">Terminées: <?= $stat['completed'] ?></p>
                                <p class="mb-0 text-warning">En attente: <?= $stat['pending'] ?></p>
                                <div class="progress mt-2">
                                    <?php $percentage = $stat['total'] > 0 ? round(($stat['completed'] / $stat['total']) * 100) : 0; ?>
                                    <div class="progress-bar" style="width: <?= $percentage ?>%"><?= $percentage ?>%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- TÂCHES RÉCENTES -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-clock-history"></i> Activité Récente</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentTasks)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h4 class="mt-3">Aucune tâche trouvée</h4>
                        <p class="text-muted">Commencez par créer votre première tâche !</p>
                        <a href="?page=tasks&action=create" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Créer une tâche
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tâche</th>
                                    <th>Catégorie</th>
                                    <th>Priorité</th>
                                    <th>Statut</th>
                                    <th>Échéance</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentTasks as $task): ?>
                                <tr class="<?= $task['completed'] ? 'text-decoration-line-through opacity-75' : '' ?> <?= ($task['due_date'] && strtotime($task['due_date']) < time() && !$task['completed']) ? 'table-danger' : '' ?>">
                                    <td>
                                        <strong><?= htmlspecialchars($task['title']) ?></strong>
                                        <?php if ($task['description']): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars(substr($task['description'], 0, 50)) ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($task['category']): ?>
                                            <span class="badge bg-info"><?= htmlspecialchars($task['category']) ?></span>
                                        <?php else: ?>
                                            <small class="text-muted">Sans catégorie</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $task['priority'] === 'high' ? 'danger' : ($task['priority'] === 'medium' ? 'warning' : 'success') ?>">
                                            <?= $task['priority'] === 'high' ? 'Élevée' : ($task['priority'] === 'medium' ? 'Moyenne' : 'Faible') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($task['completed']): ?>
                                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Terminée</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning"><i class="bi bi-clock"></i> En attente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($task['due_date']): ?>
                                            <?php if (strtotime($task['due_date']) < time() && !$task['completed']): ?>
                                                <span class="text-danger">
                                                    <i class="bi bi-exclamation-triangle"></i>
                                                    <?= date('d/m/Y', strtotime($task['due_date'])) ?>
                                                </span>
                                            <?php else: ?>
                                                <?= date('d/m/Y', strtotime($task['due_date'])) ?>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <small class="text-muted">Aucune</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="?page=tasks&action=toggle&id=<?= $task['id'] ?>" 
                                               class="btn btn-outline-success" 
                                               title="Changer le statut">
                                                <i class="bi bi-<?= $task['completed'] ? 'arrow-clockwise' : 'check' ?>"></i>
                                            </a>
                                            <a href="?page=tasks&action=edit&id=<?= $task['id'] ?>" 
                                               class="btn btn-outline-primary" 
                                               title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="?page=tasks" class="btn btn-primary">
                            <i class="bi bi-eye"></i> Voir toutes les tâches
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPTS POUR LES GRAPHIQUES -->
<script>
// Graphique de progression globale
const progressCtx = document.getElementById('progressChart').getContext('2d');
const progressChart = new Chart(progressCtx, {
    type: 'doughnut',
    data: {
        labels: ['Terminées', 'En attente', 'En retard'],
        datasets: [{
            data: [
                <?= $stats['completed'] ?? 0 ?>, 
                <?= ($stats['pending'] ?? 0) - ($stats['overdue'] ?? 0) ?>, 
                <?= $stats['overdue'] ?? 0 ?>
            ],
            backgroundColor: [
                '#28a745',
                '#ffc107', 
                '#dc3545'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Graphique par priorité
const priorityCtx = document.getElementById('priorityChart').getContext('2d');
const priorityChart = new Chart(priorityCtx, {
    type: 'bar',
    data: {
        labels: [
            <?php if (!empty($priorityStats)): ?>
                <?php foreach ($priorityStats as $stat): ?>
                '<?= ucfirst($stat['priority']) ?>',
                <?php endforeach; ?>
            <?php else: ?>
            <?php endif; ?>
        ],
        datasets: [{
            label: 'Total',
            data: [
                <?php if (!empty($priorityStats)): ?>
                    <?php foreach ($priorityStats as $stat): ?>
                    <?= $stat['total'] ?>,
                    <?php endforeach; ?>
                <?php else: ?>
                    
                <?php endif; ?>
            ],
            backgroundColor: [
                <?php if (!empty($priorityStats)): ?>
                    <?php foreach ($priorityStats as $stat): ?>
                    '<?= $stat['priority'] == 'high' ? '#dc3545' : ($stat['priority'] == 'medium' ? '#ffc107' : '#28a745') ?>',
                    <?php endforeach; ?>
                <?php else: ?>
                <?php endif; ?>
            ],
            borderWidth: 0
        }, {
            label: 'Terminées',
            data: [
                <?php if (!empty($priorityStats)): ?>
                    <?php foreach ($priorityStats as $stat): ?>
                    <?= $stat['completed'] ?>,
                    <?php endforeach; ?>
                <?php else: ?>
                <?php endif; ?>
            ],
            backgroundColor: 'rgba(40, 167, 69, 0.7)',
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>