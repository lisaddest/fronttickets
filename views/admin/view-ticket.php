<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Ticket;

$this->title = 'Detalle del Ticket - ' . $ticket->id;

$departments = [
    'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary'],
    'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success'],
    'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info']
];

$dept = $departments[$ticket->departamento];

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
                        <small>ID: <?= $ticket->id ?></small>
                    </div>
                    <div>
                        <a href="<?= Url::to(['admin/edit-ticket', 'id' => $ticket->id]) ?>" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-edit me-1"></i> Editar
                        </a>
                        <a href="<?= Url::to(['admin/tickets']) ?>" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Información del Departamento -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="dept-icon bg-<?= $dept['color'] ?>" style="width: 80px; height: 80px;">
                                <i class="<?= $dept['icon'] ?>"></i>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h3><?= Html::encode($ticket->asunto) ?></h3>
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge bg-<?= $prioridadColors[$ticket->prioridad] ?>">
                                    Prioridad: <?= ucfirst($ticket->prioridad) ?>
                                </span>
                                <span class="badge bg-<?= $estadoColors[$ticket->estado] ?>">
                                    Estado: <?= str_replace('_', ' ', ucfirst($ticket->estado)) ?>
                                </span>
                                <span class="badge bg-<?= $dept['color'] ?>">
                                    <?= $dept['name'] ?>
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
                                    <td><?= Html::encode($ticket->nombre) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><a href="mailto:<?= $ticket->email ?>"><?= Html::encode($ticket->email) ?></a></td>
                                </tr>
                                <?php if (!empty($ticket->telefono)): ?>
                                <tr>
                                    <td><strong>Teléfono:</strong></td>
                                    <td><?= Html::encode($ticket->telefono) ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td><strong>Comandancia:</strong></td>
                                    <td><?= Html::encode($ticket->comandancia) ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-clock me-2"></i>Información del Ticket</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Fecha de Creación:</strong></td>
                                    <td><?= date('d/m/Y H:i:s', strtotime($ticket->created_at)) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Última Actualización:</strong></td>
                                    <td><?= date('d/m/Y H:i:s', strtotime($ticket->updated_at)) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Departamento:</strong></td>
                                    <td><?= $dept['name'] ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Prioridad:</strong></td>
                                    <td>
                                        <span class="badge bg-<?= $prioridadColors[$ticket->prioridad] ?>">
                                            <?= ucfirst($ticket->prioridad) ?>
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
                            <p class="mb-0"><?= nl2br(Html::encode($ticket->descripcion)) ?></p>
                        </div>
                    </div>
                    
                    <!-- Cambiar Estado -->
                    <div class="mb-4">
                        <h5><i class="fas fa-tasks me-2"></i>Cambiar Estado</h5>
                        <?= Html::beginForm(['admin/update-status'], 'POST', ['class' => 'row g-3']) ?>
                            <?= Html::hiddenInput('ticket_id', $ticket->id) ?>
                            <div class="col-md-6">
                                <?= Html::dropDownList('nuevo_estado', $ticket->estado, Ticket::getEstadoOptions(), ['class' => 'form-select']) ?>
                            </div>
                            <div class="col-md-6">
                                <?= Html::submitButton('<i class="fas fa-save me-1"></i> Actualizar Estado', ['class' => 'btn btn-primary']) ?>
                            </div>
                        <?= Html::endForm() ?>
                    </div>
                    
                    <!-- Acciones -->
                    <div class="d-flex gap-2">
                        <a href="<?= Url::to(['admin/edit-ticket', 'id' => $ticket->id]) ?>" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i> Editar Ticket
                        </a>
                        <button class="btn btn-danger" onclick="deleteTicket('<?= $ticket->id ?>')">
                            <i class="fas fa-trash me-1"></i> Eliminar Ticket
                        </button>
                        <a href="<?= Url::to(['admin/tickets']) ?>" class="btn btn-secondary">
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
        form.action = '<?= Url::to(['admin/delete-ticket']) ?>/' + id;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
