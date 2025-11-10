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
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Departamento</label>
                    <select name="departamento" class="form-select" onchange="this.form.submit()">
                        <option value="todos" <?php echo $filters['departamento'] === 'todos' ? 'selected' : ''; ?>>Todos los departamentos</option>
                        <option value="sistemas" <?php echo $filters['departamento'] === 'sistemas' ? 'selected' : ''; ?>>Sistemas</option>
                        <option value="mantenimiento" <?php echo $filters['departamento'] === 'mantenimiento' ? 'selected' : ''; ?>>Mantenimiento</option>
                        <option value="pcm" <?php echo $filters['departamento'] === 'pcm' ? 'selected' : ''; ?>>PCM</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" onchange="this.form.submit()">
                        <option value="todos" <?php echo $filters['estado'] === 'todos' ? 'selected' : ''; ?>>Todos los estados</option>
                        <option value="pendiente" <?php echo $filters['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                        <option value="atendido" <?php echo $filters['estado'] === 'atendido' ? 'selected' : ''; ?>>Atendidos</option>
                        <option value="cancelado" <?php echo $filters['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelados</option>
                        <option value="sin_evaluar" <?php echo $filters['estado'] === 'sin_evaluar' ? 'selected' : ''; ?>>Sin evaluar</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha desde</label>
                    <input type="date" name="fecha_desde" class="form-control" value="<?php echo $filters['fecha_desde']; ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha hasta</label>
                    <input type="date" name="fecha_hasta" class="form-control" value="<?php echo $filters['fecha_hasta']; ?>" onchange="this.form.submit()">
                </div>
            </form>
        </div>
    </div>

    <!-- Gráfica Semanal -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-chart-line me-2"></i>
                Tickets por Semana
            </h5>
        </div>
        <div class="card-body">
            <canvas id="weeklyChart" height="100"></canvas>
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
                <div class="card stat-card" onclick="location.href='/admin/solicitudes'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-primary me-3">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Total de Tickets</h6>
                            <h3 class="mb-0"><?php echo $stats['total']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?estado=pendiente'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-warning me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Pendientes</h6>
                            <h3 class="mb-0"><?php echo $stats['pendientes']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?estado=atendido'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-success me-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Atendidos</h6>
                            <h3 class="mb-0"><?php echo $stats['atendidos']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?estado=sin_evaluar'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-secondary me-3">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Sin Evaluar</h6>
                            <h3 class="mb-0"><?php echo $stats['sinEvaluar']; ?></h3>
                        </div>
                    </div>
                </div>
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
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?departamento=sistemas'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-primary me-3">
                            <i class="fas fa-desktop"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Sistemas</h6>
                            <h3 class="mb-0"><?php echo $stats['sistemas']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?departamento=mantenimiento'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-success me-3">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Mantenimiento</h6>
                            <h3 class="mb-0"><?php echo $stats['mantenimiento']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?departamento=pcm'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-info me-3">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">PCM</h6>
                            <h3 class="mb-0"><?php echo $stats['pcm']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="mb-4">
        <h5 class="mb-3">
            <i class="fas fa-users me-2"></i>
            Departamento Seleccionado
        </h5>
        <div class="row">
            <div class="col-md-4">
                <?php 
                $deptInfo = $departments[$filters['departamento']];
                $deptStat = $stats[$filters['departamento']];
                ?>
                <div class="card stat-card" onclick="location.href='/admin/solicitudes?departamento=<?php echo $filters['departamento']; ?>'">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-<?php echo $deptInfo['color']; ?> me-3">
                            <i class="<?php echo $deptInfo['icon']; ?>"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0"><?php echo $deptInfo['name']; ?></h6>
                            <h3 class="mb-0"><?php echo $deptStat; ?></h3>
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
                    $dept = $departments[$ticket['departamento']];
                ?>
                <div class="recent-ticket mb-3" onclick="location.href='/admin/tickets/<?php echo $ticket['id']; ?>'" style="cursor: pointer;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-<?php echo $dept['color']; ?> me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                <i class="<?php echo $dept['icon']; ?>"></i>
                            </div>
                            <div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($ticket['asunto']); ?></h6>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($ticket['nombre']); ?> - 
                                    <?php echo htmlspecialchars($ticket['comandancia']); ?>
                                </small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-<?php echo $prioridadColors[$ticket['prioridad']]; ?>">
                                <?php echo ucfirst($ticket['prioridad']); ?>
                            </span>
                            <span class="badge bg-<?php echo $estadoColors[$ticket['estado']]; ?>">
                                <?php echo str_replace('_', ' ', ucfirst($ticket['estado'])); ?>
                            </span>
                            <small class="text-muted">
                                <?php echo date('d/m/Y', strtotime($ticket['fechaCreacion'])); ?>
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
// Configurar gráfica semanal
const ctx = document.getElementById('weeklyChart').getContext('2d');
const weeklyChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($weeklyData['labels']); ?>,
        datasets: [{
            label: 'Tickets por Semana',
            data: <?php echo json_encode($weeklyData['data']); ?>,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Progreso de Tickets Semanales'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>
