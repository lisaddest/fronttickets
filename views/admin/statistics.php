<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Estadísticas';

$departments = [
    'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary'],
    'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success'],
    'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info']
];
?>

<div class="container-fluid py-4">
    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>
                Filtros
            </h5>
        </div>
        <div class="card-body">
            <?= Html::beginForm('', 'GET', ['class' => 'row g-3']) ?>
                <div class="col-md-3">
                    <label class="form-label">Departamento</label>
                    <?= Html::dropDownList('departamento', $filters['departamento'], [
                        'todos' => 'Todos los departamentos',
                        'sistemas' => 'Sistemas',
                        'mantenimiento' => 'Mantenimiento',
                        'pcm' => 'PCM'
                    ], ['class' => 'form-select', 'onchange' => 'this.form.submit()']) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <?= Html::dropDownList('estado', $filters['estado'], [
                        'todos' => 'Todos los estados',
                        'pendiente' => 'Pendientes',
                        'atendido' => 'Atendidos',
                        'cancelado' => 'Cancelados',
                        'sin_evaluar' => 'Sin evaluar'
                    ], ['class' => 'form-select', 'onchange' => 'this.form.submit()']) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha desde</label>
                    <?= Html::input('date', 'fecha_desde', $filters['fecha_desde'], ['class' => 'form-control', 'onchange' => 'this.form.submit()']) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha hasta</label>
                    <?= Html::input('date', 'fecha_hasta', $filters['fecha_hasta'], ['class' => 'form-control', 'onchange' => 'this.form.submit()']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <!-- Estadísticas Principales -->
    <div class="mb-4">
        <h5 class="mb-3">
            <i class="fas fa-chart-bar me-2"></i>
            Estadísticas Generales
        </h5>
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='<?= Url::to(['admin/tickets']) ?>'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-primary me-3">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Total de Tickets</h6>
                            <h3 class="mb-0"><?= $stats['total'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='<?= Url::to(['admin/tickets', 'estado' => 'pendiente']) ?>'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-warning me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Pendientes</h6>
                            <h3 class="mb-0"><?= $stats['pendientes'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='<?= Url::to(['admin/tickets', 'estado' => 'atendido']) ?>'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-success me-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Atendidos</h6>
                            <h3 class="mb-0"><?= $stats['atendidos'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='<?= Url::to(['admin/tickets', 'estado' => 'sin_evaluar']) ?>'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-secondary me-3">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Sin Evaluar</h6>
                            <h3 class="mb-0"><?= $stats['sinEvaluar'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfica Semanal -->
    <div class="mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    Progreso Semanal de Tickets
                </h5>
            </div>
            <div class="card-body">
                <canvas id="weeklyChart" width="400" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Estadísticas por Departamento -->
    <?php if ($filters['departamento'] === 'todos'): ?>
    <div class="mb-4">
        <h5 class="mb-3">
            <i class="fas fa-users me-2"></i>
            Por Departamento
        </h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card stat-card" onclick="location.href='<?= Url::to(['admin/tickets', 'departamento' => 'sistemas']) ?>'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-primary me-3">
                            <i class="fas fa-desktop"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Sistemas</h6>
                            <h3 class="mb-0"><?= $stats['sistemas'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card" onclick="location.href='<?= Url::to(['admin/tickets', 'departamento' => 'mantenimiento']) ?>'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-success me-3">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Mantenimiento</h6>
                            <h3 class="mb-0"><?= $stats['mantenimiento'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card" onclick="location.href='<?= Url::to(['admin/tickets', 'departamento' => 'pcm']) ?>'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-info me-3">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">PCM</h6>
                            <h3 class="mb-0"><?= $stats['pcm'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tickets Recientes -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-chart-line me-2"></i>
                Tickets Recientes
            </h5>
            <small class="text-muted">Últimos tickets registrados en el sistema</small>
        </div>
        <div class="card-body">
            <?php if (empty($recentTickets)): ?>
            <p class="text-muted text-center py-4">No hay tickets para mostrar con los filtros aplicados</p>
            <?php else: ?>
            <div class="space-y-3">
                <?php 
                $estadoColors = [
                    'pendiente' => 'warning',
                    'atendido' => 'success',
                    'cancelado' => 'danger',
                    'sin_evaluar' => 'secondary'
                ];
                
                $prioridadColors = [
                    'baja' => 'info',
                    'media' => 'warning',
                    'alta' => 'danger',
                    'urgente' => 'dark'
                ];
                
                foreach ($recentTickets as $ticket): 
                    $dept = $departments[$ticket->departamento];
                ?>
                <div class="recent-ticket mb-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-<?= $dept['color'] ?> me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                <i class="<?= $dept['icon'] ?>"></i>
                            </div>
                            <div>
                                <h6 class="mb-1"><?= Html::encode($ticket->asunto) ?></h6>
                                <small class="text-muted">
                                    <?= Html::encode($ticket->nombre) ?> - 
                                    <?= Html::encode($ticket->comandancia) ?>
                                </small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-<?= $prioridadColors[$ticket->prioridad] ?>">
                                <?= ucfirst($ticket->prioridad) ?>
                            </span>
                            <span class="badge bg-<?= $estadoColors[$ticket->estado] ?>">
                                <?= str_replace('_', ' ', ucfirst($ticket->estado)) ?>
                            </span>
                            <small class="text-muted">
                                <?= date('d/m/Y', strtotime($ticket->created_at)) ?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Gráfica semanal
const ctx = document.getElementById('weeklyChart').getContext('2d');
const weeklyChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($weeklyData['labels']) ?>,
        datasets: [{
            label: 'Tickets por Semana',
            data: <?= json_encode($weeklyData['data']) ?>,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
