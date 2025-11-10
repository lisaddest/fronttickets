<?php
// Cargar tickets
$tickets = [];
if (file_exists('../data/tickets.json')) {
    $tickets = json_decode(file_get_contents('../data/tickets.json'), true) ?? [];
}

// Filtros
$selectedDepartment = $_GET['departamento'] ?? 'todos';
$selectedEstado = $_GET['estado'] ?? 'todos';
$fechaDesde = $_GET['fecha_desde'] ?? '';
$fechaHasta = $_GET['fecha_hasta'] ?? '';

// Aplicar filtros
$filteredTickets = array_filter($tickets, function($ticket) use ($selectedDepartment, $selectedEstado, $fechaDesde, $fechaHasta) {
    $departmentMatch = $selectedDepartment === 'todos' || $ticket['departamento'] === $selectedDepartment;
    $estadoMatch = $selectedEstado === 'todos' || $ticket['estado'] === $selectedEstado;
    
    $dateMatch = true;
    if ($fechaDesde) {
        $dateMatch = $dateMatch && (strtotime($ticket['fechaCreacion']) >= strtotime($fechaDesde));
    }
    if ($fechaHasta) {
        $dateMatch = $dateMatch && (strtotime($ticket['fechaCreacion']) <= strtotime($fechaHasta . ' 23:59:59'));
    }
    
    return $departmentMatch && $estadoMatch && $dateMatch;
});

// Calcular estadísticas
$stats = [
    'total' => count($filteredTickets),
    'pendientes' => count(array_filter($filteredTickets, fn($t) => $t['estado'] === 'pendiente')),
    'atendidos' => count(array_filter($filteredTickets, fn($t) => $t['estado'] === 'atendido')),
    'cancelados' => count(array_filter($filteredTickets, fn($t) => $t['estado'] === 'cancelado')),
    'sinEvaluar' => count(array_filter($filteredTickets, fn($t) => $t['estado'] === 'sin_evaluar')),
    'sistemas' => count(array_filter($filteredTickets, fn($t) => $t['departamento'] === 'sistemas')),
    'mantenimiento' => count(array_filter($filteredTickets, fn($t) => $t['departamento'] === 'mantenimiento')),
    'pcm' => count(array_filter($filteredTickets, fn($t) => $t['departamento'] === 'pcm'))
];

$departments = [
    'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary'],
    'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success'],
    'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info']
];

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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Sistema de Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
            border: none;
            border-radius: 15px;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        .recent-ticket {
            transition: background-color 0.2s ease;
            border-radius: 10px;
            padding: 15px;
            border: 1px solid #e9ecef;
        }
        .recent-ticket:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <a href="../index.php" class="btn btn-outline-light btn-sm me-3">
                    <i class="fas fa-home me-1"></i> Inicio
                </a>
                <h4 class="navbar-brand mb-0">Panel Administrativo</h4>
            </div>
            <a href="tickets.php" class="btn btn-primary">
                <i class="fas fa-list me-2"></i>
                Ver Todos los Tickets
            </a>
        </div>
    </nav>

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
                            <option value="todos" <?php echo $selectedDepartment === 'todos' ? 'selected' : ''; ?>>Todos los departamentos</option>
                            <option value="sistemas" <?php echo $selectedDepartment === 'sistemas' ? 'selected' : ''; ?>>Sistemas</option>
                            <option value="mantenimiento" <?php echo $selectedDepartment === 'mantenimiento' ? 'selected' : ''; ?>>Mantenimiento</option>
                            <option value="pcm" <?php echo $selectedDepartment === 'pcm' ? 'selected' : ''; ?>>PCM</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select" onchange="this.form.submit()">
                            <option value="todos" <?php echo $selectedEstado === 'todos' ? 'selected' : ''; ?>>Todos los estados</option>
                            <option value="pendiente" <?php echo $selectedEstado === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                            <option value="atendido" <?php echo $selectedEstado === 'atendido' ? 'selected' : ''; ?>>Atendidos</option>
                            <option value="cancelado" <?php echo $selectedEstado === 'cancelado' ? 'selected' : ''; ?>>Cancelados</option>
                            <option value="sin_evaluar" <?php echo $selectedEstado === 'sin_evaluar' ? 'selected' : ''; ?>>Sin evaluar</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha desde</label>
                        <input type="date" name="fecha_desde" class="form-control" value="<?php echo $fechaDesde; ?>" onchange="this.form.submit()">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha hasta</label>
                        <input type="date" name="fecha_hasta" class="form-control" value="<?php echo $fechaHasta; ?>" onchange="this.form.submit()">
                    </div>
                </form>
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
                    <div class="card stat-card" onclick="location.href='tickets.php'">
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
                    <div class="card stat-card" onclick="location.href='tickets.php?estado=pendiente'">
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
                    <div class="card stat-card" onclick="location.href='tickets.php?estado=atendido'">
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
                    <div class="card stat-card" onclick="location.href='tickets.php?estado=sin_evaluar'">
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
        <?php if ($selectedDepartment === 'todos'): ?>
        <div class="mb-4">
            <h5 class="mb-3">
                <i class="fas fa-users me-2"></i>
                Por Departamento
            </h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card stat-card" onclick="location.href='tickets.php?departamento=sistemas'">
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
                    <div class="card stat-card" onclick="location.href='tickets.php?departamento=mantenimiento'">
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
                    <div class="card stat-card" onclick="location.href='tickets.php?departamento=pcm'">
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
                    $deptInfo = $departments[$selectedDepartment];
                    $deptStat = $stats[$selectedDepartment];
                    ?>
                    <div class="card stat-card" onclick="location.href='tickets.php?departamento=<?php echo $selectedDepartment; ?>'">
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
                <?php 
                $recentTickets = array_slice(array_reverse($filteredTickets), 0, 5);
                if (empty($recentTickets)): 
                ?>
                <p class="text-muted text-center py-4">No hay tickets para mostrar con los filtros aplicados</p>
                <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($recentTickets as $ticket): 
                        $dept = $departments[$ticket['departamento']];
                    ?>
                    <div class="recent-ticket mb-3">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
