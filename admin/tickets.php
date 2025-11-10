<?php
// Cargar tickets
$tickets = [];
if (file_exists('../data/tickets.json')) {
    $tickets = json_decode(file_get_contents('../data/tickets.json'), true) ?? [];
}

// Procesar cambio de estado
if ($_POST && isset($_POST['ticket_id']) && isset($_POST['nuevo_estado'])) {
    $ticketId = $_POST['ticket_id'];
    $nuevoEstado = $_POST['nuevo_estado'];
    
    for ($i = 0; $i < count($tickets); $i++) {
        if ($tickets[$i]['id'] === $ticketId) {
            $tickets[$i]['estado'] = $nuevoEstado;
            $tickets[$i]['fechaActualizacion'] = date('Y-m-d H:i:s');
            break;
        }
    }
    
    file_put_contents('../data/tickets.json', json_encode($tickets, JSON_PRETTY_PRINT));
    header('Location: tickets.php?' . $_SERVER['QUERY_STRING']);
    exit;
}

// Filtros
$searchTerm = $_GET['search'] ?? '';
$selectedDepartment = $_GET['departamento'] ?? 'todos';
$selectedEstado = $_GET['estado'] ?? 'todos';
$selectedComandancia = $_GET['comandancia'] ?? 'todos';
$sortBy = $_GET['sort'] ?? 'fecha';
$sortOrder = $_GET['order'] ?? 'desc';

// Obtener comandancias únicas
$comandancias = array_unique(array_column($tickets, 'comandancia'));
sort($comandancias);

// Aplicar filtros
$filteredTickets = array_filter($tickets, function($ticket) use ($searchTerm, $selectedDepartment, $selectedEstado, $selectedComandancia) {
    $searchMatch = empty($searchTerm) || 
                   stripos($ticket['asunto'], $searchTerm) !== false ||
                   stripos($ticket['nombre'], $searchTerm) !== false ||
                   stripos($ticket['id'], $searchTerm) !== false;
    
    $departmentMatch = $selectedDepartment === 'todos' || $ticket['departamento'] === $selectedDepartment;
    $estadoMatch = $selectedEstado === 'todos' || $ticket['estado'] === $selectedEstado;
    $comandanciaMatch = $selectedComandancia === 'todos' || $ticket['comandancia'] === $selectedComandancia;
    
    return $searchMatch && $departmentMatch && $estadoMatch && $comandanciaMatch;
});

// Ordenar
usort($filteredTickets, function($a, $b) use ($sortBy, $sortOrder) {
    switch ($sortBy) {
        case 'fecha':
            $aValue = strtotime($a['fechaCreacion']);
            $bValue = strtotime($b['fechaCreacion']);
            break;
        case 'prioridad':
            $prioridadOrder = ['baja' => 1, 'media' => 2, 'alta' => 3, 'urgente' => 4];
            $aValue = $prioridadOrder[$a['prioridad']];
            $bValue = $prioridadOrder[$b['prioridad']];
            break;
        case 'estado':
            $aValue = $a['estado'];
            $bValue = $b['estado'];
            break;
        default:
            $aValue = $a['asunto'];
            $bValue = $b['asunto'];
    }
    
    if ($sortOrder === 'asc') {
        return $aValue <=> $bValue;
    } else {
        return $bValue <=> $aValue;
    }
});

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
    <title>Gestión de Tickets - Sistema de Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .ticket-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
            border-radius: 15px;
        }
        .ticket-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .dept-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <a href="index.php" class="btn btn-outline-light btn-sm me-3">
                    <i class="fas fa-chart-bar me-1"></i> Dashboard
                </a>
                <h4 class="navbar-brand mb-0">Gestión de Tickets</h4>
            </div>
            <div class="text-light">
                <?php echo count($filteredTickets); ?> de <?php echo count($tickets); ?> tickets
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
                                   value="<?php echo htmlspecialchars($searchTerm); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select name="departamento" class="form-select">
                            <option value="todos" <?php echo $selectedDepartment === 'todos' ? 'selected' : ''; ?>>Todos</option>
                            <option value="sistemas" <?php echo $selectedDepartment === 'sistemas' ? 'selected' : ''; ?>>Sistemas</option>
                            <option value="mantenimiento" <?php echo $selectedDepartment === 'mantenimiento' ? 'selected' : ''; ?>>Mantenimiento</option>
                            <option value="pcm" <?php echo $selectedDepartment === 'pcm' ? 'selected' : ''; ?>>PCM</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="estado" class="form-select">
                            <option value="todos" <?php echo $selectedEstado === 'todos' ? 'selected' : ''; ?>>Todos</option>
                            <option value="sin_evaluar" <?php echo $selectedEstado === 'sin_evaluar' ? 'selected' : ''; ?>>Sin evaluar</option>
                            <option value="pendiente" <?php echo $selectedEstado === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                            <option value="atendido" <?php echo $selectedEstado === 'atendido' ? 'selected' : ''; ?>>Atendidos</option>
                            <option value="cancelado" <?php echo $selectedEstado === 'cancelado' ? 'selected' : ''; ?>>Cancelados</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="comandancia" class="form-select">
                            <option value="todos" <?php echo $selectedComandancia === 'todos' ? 'selected' : ''; ?>>Todas</option>
                            <?php foreach ($comandancias as $comandancia): ?>
                            <option value="<?php echo $comandancia; ?>" <?php echo $selectedComandancia === $comandancia ? 'selected' : ''; ?>>
                                <?php echo $comandancia; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort" class="form-select">
                            <option value="fecha" <?php echo $sortBy === 'fecha' ? 'selected' : ''; ?>>Fecha</option>
                            <option value="prioridad" <?php echo $sortBy === 'prioridad' ? 'selected' : ''; ?>>Prioridad</option>
                            <option value="estado" <?php echo $sortBy === 'estado' ? 'selected' : ''; ?>>Estado</option>
                            <option value="asunto" <?php echo $sortBy === 'asunto' ? 'selected' : ''; ?>>Asunto</option>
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
        <?php if (empty($filteredTickets)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 fs-5">No se encontraron tickets con los filtros aplicados</p>
            </div>
        </div>
        <?php else: ?>
        <div class="row">
            <?php foreach ($filteredTickets as $ticket): 
                $dept = $departments[$ticket['departamento']];
            ?>
            <div class="col-12 mb-4">
                <div class="card ticket-card">
                    <div class="card-body">
                        <div class="row align-items-start">
                            <div class="col-md-1">
                                <div class="dept-icon bg-<?php echo $dept['color']; ?>">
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
                                    <form method="POST" class="d-inline">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewTicket(id) {
            alert('Ver ticket: ' + id);
        }
        
        function editTicket(id) {
            alert('Editar ticket: ' + id);
        }
        
        function deleteTicket(id) {
            if (confirm('¿Estás seguro de que quieres eliminar este ticket?')) {
                alert('Eliminar ticket: ' + id);
            }
        }
    </script>
</body>
</html>
