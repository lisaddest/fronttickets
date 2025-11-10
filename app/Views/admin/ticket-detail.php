<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            <i class="fas fa-ticket-alt me-2"></i>
                            Detalle del Ticket
                        </h4>
                        <small>ID: <?php echo $ticket['id']; ?></small>
                    </div>
                    <div>
                        <a href="/admin/tickets/<?php echo $ticket['id']; ?>/edit" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-edit me-1"></i> Editar
                        </a>
                        <a href="/admin/solicitudes" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php 
                    $dept = $departments[$ticket['departamento']];
                    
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
                    
                    <!-- Información del Departamento -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="dept-icon bg-<?php echo $dept['color']; ?>" style="width: 80px; height: 80px;">
                                <i class="<?php echo $dept['icon']; ?>"></i>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h3><?php echo htmlspecialchars($ticket['asunto']); ?></h3>
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge bg-<?php echo $prioridadColors[$ticket['prioridad']]; ?>">
                                    Prioridad: <?php echo ucfirst($ticket['prioridad']); ?>
                                </span>
                                <span class="badge bg-<?php echo $estadoColors[$ticket['estado']]; ?>">
                                    Estado: <?php echo str_replace('_', ' ', ucfirst($ticket['estado'])); ?>
                                </span>
                                <span class="badge bg-<?php echo $dept['color']; ?>">
                                    <?php echo $dept['name']; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información del Solicitante -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5><i class="fas fa-user me-2"></i>Información del Solicitante</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nombre:</strong></td>
                                    <td><?php echo htmlspecialchars($ticket['nombre']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><a href="mailto:<?php echo $ticket['email']; ?>"><?php echo htmlspecialchars($ticket['email']); ?></a></td>
                                </tr>
                                <?php if (!empty($ticket['telefono'])): ?>
                                <tr>
                                    <td><strong>Teléfono:</strong></td>
                                    <td><?php echo htmlspecialchars($ticket['telefono']); ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td><strong>Comandancia:</strong></td>
                                    <td><?php echo htmlspecialchars($ticket['comandancia']); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-clock me-2"></i>Información del Ticket</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Fecha de Creación:</strong></td>
                                    <td><?php echo date('d/m/Y H:i:s', strtotime($ticket['fechaCreacion'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Última Actualización:</strong></td>
                                    <td><?php echo date('d/m/Y H:i:s', strtotime($ticket['fechaActualizacion'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Departamento:</strong></td>
                                    <td><?php echo $dept['name']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Prioridad:</strong></td>
                                    <td>
                                        <span class="badge bg-<?php echo $prioridadColors[$ticket['prioridad']]; ?>">
                                            <?php echo ucfirst($ticket['prioridad']); ?>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Descripción del Problema -->
                    <div class="mb-4">
                        <h5><i class="fas fa-file-alt me-2"></i>Descripción del Problema</h5>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($ticket['descripcion'])); ?></p>
                        </div>
                    </div>
                    
                    <!-- Cambiar Estado -->
                    <div class="mb-4">
                        <h5><i class="fas fa-tasks me-2"></i>Cambiar Estado</h5>
                        <form method="POST" action="/admin/tickets/update-status" class="row g-3">
                            <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                            <div class="col-md-6">
                                <select name="nuevo_estado" class="form-select">
                                    <option value="sin_evaluar" <?php echo $ticket['estado'] === 'sin_evaluar' ? 'selected' : ''; ?>>Sin evaluar</option>
                                    <option value="pendiente" <?php echo $ticket['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                    <option value="atendido" <?php echo $ticket['estado'] === 'atendido' ? 'selected' : ''; ?>>Atendido</option>
                                    <option value="cancelado" <?php echo $ticket['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Actualizar Estado
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Acciones -->
                    <div class="d-flex gap-2">
                        <a href="/admin/tickets/<?php echo $ticket['id']; ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i> Editar Ticket
                        </a>
                        <button class="btn btn-danger" onclick="deleteTicket('<?php echo $ticket['id']; ?>')">
                            <i class="fas fa-trash me-1"></i> Eliminar Ticket
                        </button>
                        <a href="/admin/solicitudes" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Volver a la Lista
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteTicket(id) {
    if (confirm('¿Estás seguro de que quieres eliminar este ticket? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/tickets/' + id + '/delete';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
