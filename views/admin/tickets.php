<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;
use app\models\Ticket;

$this->title = 'Gestión de Tickets';

$departments = [
    'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary'],
    'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success'],
    'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info']
];
?>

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
            <?= Html::beginForm('', 'GET', ['class' => 'row g-3']) ?>
                <div class="col-md-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <?= Html::textInput('search', $filters['search'] ?? '', ['class' => 'form-control', 'placeholder' => 'Buscar tickets...']) ?>
                    </div>
                </div>
                <div class="col-md-2">
                    <?= Html::dropDownList('departamento', $filters['departamento'] ?? 'todos', [
                        'todos' => 'Todos',
                        'sistemas' => 'Sistemas',
                        'mantenimiento' => 'Mantenimiento',
                        'pcm' => 'PCM'
                    ], ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::dropDownList('estado', $filters['estado'] ?? 'todos', [
                        'todos' => 'Todos',
                        'sin_evaluar' => 'Sin evaluar',
                        'pendiente' => 'Pendientes',
                        'atendido' => 'Atendidos',
                        'cancelado' => 'Cancelados'
                    ], ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::dropDownList('comandancia', $filters['comandancia'] ?? 'todos', 
                        array_merge(['todos' => 'Todas'], array_combine($comandancias, $comandancias)),
                        ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::dropDownList('sort', $filters['sort'] ?? 'fecha', [
                        'fecha' => 'Fecha',
                        'prioridad' => 'Prioridad',
                        'estado' => 'Estado',
                        'asunto' => 'Asunto'
                    ], ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::submitButton('<i class="fas fa-search me-1"></i> Filtrar', ['class' => 'btn btn-primary w-100']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <!-- Lista de Tickets -->
    <?php if (empty($dataProvider->getModels())): ?>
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
        
        foreach ($dataProvider->getModels() as $ticket): 
            $dept = $departments[$ticket->departamento];
        ?>
        <div class="col-12 mb-4">
            <div class="card ticket-card">
                <div class="card-body">
                    <div class="row align-items-start">
                        <div class="col-md-1">
                            <div class="dept-icon bg-<?= $dept['color'] ?>" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                <i class="<?= $dept['icon'] ?>"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-2">
                                <h5 class="mb-0 me-2">
                                    <a href="<?= Url::to(['admin/view-ticket', 'id' => $ticket->id]) ?>" class="text-decoration-none">
                                        <?= Html::encode($ticket->asunto) ?>
                                    </a>
                                </h5>
                                <span class="badge bg-light text-dark"><?= $ticket->id ?></span>
                            </div>
                            <p class="text-muted mb-3"><?= Html::encode(substr($ticket->descripcion, 0, 150)) ?>...</p>
                            
                            <div class="row text-sm">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Solicitante:</strong> <?= Html::encode($ticket->nombre) ?></p>
                                    <p class="mb-1"><strong>Email:</strong> <?= Html::encode($ticket->email) ?></p>
                                    <?php if (!empty($ticket->telefono)): ?>
                                    <p class="mb-1"><strong>Teléfono:</strong> <?= Html::encode($ticket->telefono) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Comandancia:</strong> <?= Html::encode($ticket->comandancia) ?></p>
                                    <p class="mb-1"><strong>Departamento:</strong> <?= $dept['name'] ?></p>
                                    <p class="mb-1"><strong>Creado:</strong> <?= date('d/m/Y H:i', strtotime($ticket->created_at)) ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-end">
                            <div class="mb-3">
                                <span class="badge bg-<?= $prioridadColors[$ticket->prioridad] ?> me-2">
                                    <?= ucfirst($ticket->prioridad) ?>
                                </span>
                                <br><br>
                                <?= Html::beginForm(['admin/update-status'], 'POST', ['class' => 'd-inline']) ?>
                                    <?= Html::hiddenInput('ticket_id', $ticket->id) ?>
                                    <?= Html::dropDownList('nuevo_estado', $ticket->estado, Ticket::getEstadoOptions(), [
                                        'class' => 'form-select form-select-sm',
                                        'onchange' => 'this.form.submit()'
                                    ]) ?>
                                <?= Html::endForm() ?>
                            </div>
                            
                            <div class="btn-group-vertical" role="group">
                                <a href="<?= Url::to(['admin/view-ticket', 'id' => $ticket->id]) ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?= Url::to(['admin/edit-ticket', 'id' => $ticket->id]) ?>" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteTicket('<?= $ticket->id ?>')">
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
    
    <!-- Paginación -->
    <div class="d-flex justify-content-center">
        <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
    </div>
    <?php endif; ?>
</div>

<script>
function deleteTicket(id) {
    if (confirm('¿Estás seguro de que quieres eliminar este ticket?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= Url::to(['admin/delete-ticket']) ?>/' + id;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
