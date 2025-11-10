<?php
session_start();

// Procesar formulario si se envía
if ($_POST) {
    $ticket = [
        'id' => 'TK-' . substr(time(), -6),
        'nombre' => $_POST['nombre'],
        'email' => $_POST['email'],
        'telefono' => $_POST['telefono'] ?? '',
        'comandancia' => $_POST['comandancia'],
        'departamento' => $_POST['departamento'],
        'asunto' => $_POST['asunto'],
        'descripcion' => $_POST['descripcion'],
        'prioridad' => $_POST['prioridad'],
        'estado' => 'sin_evaluar',
        'fechaCreacion' => date('Y-m-d H:i:s'),
        'fechaActualizacion' => date('Y-m-d H:i:s')
    ];
    
    // Guardar ticket (simulado con archivo JSON)
    $tickets = [];
    if (file_exists('data/tickets.json')) {
        $tickets = json_decode(file_get_contents('data/tickets.json'), true);
    }
    
    $tickets[] = $ticket;
    
    // Crear directorio si no existe
    if (!is_dir('data')) {
        mkdir('data', 0777, true);
    }
    
    file_put_contents('data/tickets.json', json_encode($tickets, JSON_PRETTY_PRINT));
    
    $_SESSION['ticket_created'] = $ticket['id'];
    header('Location: index.php?success=1');
    exit;
}

$showSuccess = isset($_GET['success']) && isset($_SESSION['ticket_created']);
$ticketNumber = $showSuccess ? $_SESSION['ticket_created'] : '';

if ($showSuccess) {
    unset($_SESSION['ticket_created']);
}

$departments = [
    'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary', 'desc' => 'Problemas de software, hardware y redes'],
    'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success', 'desc' => 'Reparaciones y mantenimiento de equipos'],
    'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info', 'desc' => 'Gestión de procesos y mejora continua']
];

$comandancias = [
    'Comandancia General',
    'Comandancia Norte',
    'Comandancia Sur',
    'Comandancia Este',
    'Comandancia Oeste',
    'Comandancia Central'
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
            border-radius: 15px;
        }
        .dept-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        .dept-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .dept-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
        }
        .success-animation {
            animation: bounceIn 0.6s ease-out;
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-ticket-alt me-2"></i>
                Sistema de Tickets
            </a>
            <a href="admin/" class="btn btn-outline-light">
                <i class="fas fa-chart-bar me-2"></i>
                Panel Administrativo
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <?php if ($showSuccess): ?>
        <!-- Mensaje de éxito -->
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card success-animation">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        <h2 class="text-success mt-3">¡Ticket Creado!</h2>
                        <p class="text-muted mb-4">Tu ticket ha sido registrado exitosamente</p>
                        <span class="badge bg-primary fs-5 px-4 py-2">#<?php echo $ticketNumber; ?></span>
                        <p class="text-muted mt-4 small">Recibirás una respuesta pronto en tu email</p>
                        <button onclick="location.reload()" class="btn btn-primary mt-3">
                            Crear Otro Ticket
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        
        <!-- Departamentos -->
        <div class="row mb-5">
            <?php foreach ($departments as $key => $dept): ?>
            <div class="col-md-4 mb-4">
                <div class="card dept-card h-100" onclick="selectDepartment('<?php echo $key; ?>')">
                    <div class="card-body text-center">
                        <div class="dept-icon bg-<?php echo $dept['color']; ?>">
                            <i class="<?php echo $dept['icon']; ?>"></i>
                        </div>
                        <h5 class="card-title"><?php echo $dept['name']; ?></h5>
                        <p class="card-text text-muted"><?php echo $dept['desc']; ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Formulario -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-plus-circle me-2"></i>
                            Crear Nuevo Ticket
                        </h4>
                        <small>Completa el formulario para reportar tu problema o solicitud</small>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="ticketForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">Nombre Completo *</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="comandancia" class="form-label">Comandancia *</label>
                                    <select class="form-select" id="comandancia" name="comandancia" required>
                                        <option value="">Selecciona tu comandancia</option>
                                        <?php foreach ($comandancias as $comandancia): ?>
                                        <option value="<?php echo $comandancia; ?>"><?php echo $comandancia; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="departamento" class="form-label">Departamento *</label>
                                    <select class="form-select" id="departamento" name="departamento" required>
                                        <option value="">Selecciona el departamento</option>
                                        <?php foreach ($departments as $key => $dept): ?>
                                        <option value="<?php echo $key; ?>"><?php echo $dept['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="prioridad" class="form-label">Prioridad</label>
                                    <select class="form-select" id="prioridad" name="prioridad">
                                        <option value="baja">Baja</option>
                                        <option value="media" selected>Media</option>
                                        <option value="alta">Alta</option>
                                        <option value="urgente">Urgente</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="asunto" class="form-label">Asunto *</label>
                                <input type="text" class="form-control" id="asunto" name="asunto" 
                                       placeholder="Describe brevemente el problema" required>
                            </div>

                            <div class="mb-4">
                                <label for="descripcion" class="form-label">Descripción Detallada *</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="5" 
                                          placeholder="Proporciona todos los detalles posibles sobre el problema..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i>
                                Crear Ticket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectDepartment(dept) {
            document.getElementById('departamento').value = dept;
            document.getElementById('departamento').focus();
        }

        // Auto-hide success message after 5 seconds
        <?php if ($showSuccess): ?>
        setTimeout(function() {
            location.href = 'index.php';
        }, 5000);
        <?php endif; ?>
    </script>
</body>
</html>
