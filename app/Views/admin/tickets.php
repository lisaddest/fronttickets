<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <a href="/admin" class="btn btn-outline-light btn-sm me-3">
                <i class="fas fa-chart-bar me-1"></i> Dashboard
            </a>
            <h4 class="navbar-brand mb-0">Gestión de Tickets</h4>
        </div>
        <div class="text-light">
            <?php echo count($tickets); ?> de <?php echo $totalTickets; ?> tickets
        </div>
    </div>
</nav>

<div class="container-fluid py-4">
    <!-- Filtros y Búsqueda -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>
                Filtros y Búsqueda
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buscar tickets..." 
                               value="<?php echo htmlspecialchars($filters['search']); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="departamento" class="form-select">
                        <option value="todos" <?php echo $filters['departamento'] === 'todos' ? 'selected' : ''; ?>>Todos</option>
                        <option value="sistemas" <?php echo $filters['departamento'] === 'sistemas' ? 'selected' : ''; ?>>Sistemas</option>
                        <option value="mantenimiento" <?php echo $filters['departamento'] === 'mantenimiento' ? 'selected' : ''; ?>>Mantenimiento</option>
                        <option value="pcm" <?php echo $filters['departamento'] === 'pcm' ? 'selected' : ''; ?>>PCM</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="estado" class="form-select">
                        <option value="todos" <?php echo $filters['estado'] === 'todos' ? 'selected' : ''; ?>>Todos</option>
                        <option value="sin_evaluar" <?php echo $filters['estado'] === 'sin_evaluar' ? 'selected' : ''; ?>>Sin evaluar</option>
                        <option value="pendiente" <?php echo $filters['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                        <option value="atendido" <?php echo $filters['estado'] === 'atendido' ? 'selected' : ''; ?>>Atendidos</option>
                        <option value="cancelado" <?php echo $filters['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelados</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="comandancia" class="form-select">
                        <option value="todos" <?php echo $filters['comandancia'] === 'todos' ? 'selected' : ''; ?>>Todas</option>
                        <?php foreach ($comandancias as $comandancia): ?>
                        <option value="<?php echo $comandancia; ?>" <?php echo $filters['comandancia'] === $comandancia ? 'selected' : ''; ?>>
                            <?php echo $comandancia; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="fecha" <?php echo ($_GET['sort'] ?? 'fecha') === 'fecha' ? 'selected' : ''; ?>>Fecha</option>
                        <option value="prioridad" <?php echo ($_GET['sort'] ?? '') === 'prioridad' ? 'selected' : ''; ?>>Prioridad</option>
                        <option value="estado" <?php echo ($_GET['sort'] ?? '') === 'estado' ? 'selected' : ''; ?>>Estado</option>
                        <option value="asunto" <?php echo ($_GET['sort'] ?? '') === 'asunto' ? 'selected' : ''; ?>>Asunto</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Tickets -->
    <?php if (empty($tickets)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-3 fs-5">No se encontraron tickets con los filtros aplicados</p>
        </div>
    </div>
    <?php else: ?>
    <div class="row">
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
        
        foreach ($tickets as $ticket): 
            $dept = $departments[$ticket['departamento']];
        ?>
        <div class="col-12 mb-4">
            <div class="card ticket-card">
                <div class="card-body">
                    <div class="row align-items-start">
                        <div class="col-md-1">
                            <div class="dept-icon bg-<?php echo $dept['color']; ?>" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                <i class="<?php echo $dept['icon']; ?>"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-2">
                                <h5 class="mb-0 me-2"><?php echo htmlspecialchars($ticket['asunto']); ?></h5>
                                <span class="badge bg-light text-dark"><?php echo $ticket['id']; ?></span>
                            </div>
                            <p class="text-muted mb-3"><?php echo htmlspecialchars(substr($ticket['descripcion'], 0, 150)) . '...'; ?></p>
                            
                            <div class="row text-sm">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Solicitante:</strong> <?php echo htmlspecialchars($ticket['nombre']); ?></p>
                                    <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($ticket['email']); ?></p>
                                    <?php if (!empty($ticket['telefono'])): ?>
                                    <p class="mb-1"><strong>Teléfono:</strong> <?php echo htmlspecialchars($ticket['telefono']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Comandancia:</strong> <?php echo htmlspecialchars($ticket['comandancia']); ?></p>
                                    <p class="mb-1"><strong>Departamento:</strong> <?php echo $dept['name']; ?></p>
                                    <p class="mb-1"><strong>Creado:</strong> <?php echo date('d/m/Y H:i', strtotime($ticket['fechaCreacion'])); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-end">
                            <div class="mb-3">
                                <span class="badge bg-<?php echo $prioridadColors[$ticket['prioridad']]; ?> me-2">
                                    <?php echo ucfirst($ticket['prioridad']); ?>
                                </span>
                                <br><br>
                                <form method="POST" action="/admin/tickets/update-status" class="d-inline">
                                    <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                                    <select name="nuevo_estado" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="sin_evaluar" <?php echo $ticket['estado'] === 'sin_evaluar' ? 'selected' : ''; ?>>Sin evaluar</option>
                                        <option value="pendiente" <?php echo $ticket['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                        <option value="atendido" <?php echo $ticket['estado'] === 'atendido' ? 'selected' : ''; ?>>Atendido</option>
                                        <option value="cancelado" <?php echo $ticket['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                                    </select>
                                </form>
                            </div>
                            
                            <div class="btn-group-vertical" role="group">
                                <button class="btn btn-outline-primary btn-sm" onclick="viewTicket('<?php echo $ticket['id']; ?>')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" onclick="editTicket('<?php echo $ticket['id']; ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteTicket('<?php echo $ticket['id']; ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
function viewTicket(id) {
    window.open('/admin/tickets/' + id, '_blank');
}

function editTicket(id) {
    alert('Editar ticket: ' + id);
}

function deleteTicket(id) {
    if (confirm('¿Estás seguro de que quieres eliminar este ticket?')) {
        // Crear formulario para eliminar
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/tickets/' + id + '/delete';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
