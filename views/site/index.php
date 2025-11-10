<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Ticket;

$this->title = 'Sistema de Tickets';

if ($showSuccess): ?>
<!-- Mensaje de éxito -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand" href="<?= \yii\helpers\Url::to(['site/index']) ?>">
            <i class="fas fa-ticket-alt me-2"></i>
            Sistema de Tickets
        </a>
        <div>
            <?php if (!Yii::$app->user->isGuest): ?>
                <a href="<?= \yii\helpers\Url::to(['admin/statistics']) ?>" class="btn btn-success btn-sm me-2">
                    <i class="fas fa-tachometer-alt me-1"></i> Panel Admin
                </a>
                <?= Html::beginForm(['/auth/logout'], 'post', ['class' => 'd-inline']) ?>
                <?= Html::submitButton('<i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión', ['class' => 'btn btn-outline-light btn-sm']) ?>
                <?= Html::endForm() ?>
            <?php else: ?>
                <a href="<?= \yii\helpers\Url::to(['auth/login']) ?>" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card success-animation">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    <h2 class="text-success mt-3">¡Ticket Creado!</h2>
                    <p class="text-muted mb-4">Tu ticket ha sido registrado exitosamente</p>
                    <span class="badge bg-primary fs-5 px-4 py-2">#<?= Html::encode($ticketNumber) ?></span>
                    <p class="text-muted mt-4 small">Tu solicitud será procesada pronto</p>
                    <button onclick="location.href='<?= \yii\helpers\Url::to(['site/index']) ?>'" class="btn btn-primary mt-3">
                        Crear Otro Ticket
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
setTimeout(function() {
    location.href = '<?= \yii\helpers\Url::to(['site/index']) ?>';
}, 5000);
</script>

<?php else: ?>

<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand" href="<?= \yii\helpers\Url::to(['site/index']) ?>">
            <i class="fas fa-ticket-alt me-2"></i>
            Sistema de Tickets
        </a>
        <div>
            <?php if (!Yii::$app->user->isGuest): ?>
                <a href="<?= \yii\helpers\Url::to(['admin/statistics']) ?>" class="btn btn-success btn-sm me-2">
                    <i class="fas fa-tachometer-alt me-1"></i> Panel Admin
                </a>
                <?= Html::beginForm(['/auth/logout'], 'post', ['class' => 'd-inline']) ?>
                <?= Html::submitButton('<i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión', ['class' => 'btn btn-outline-light btn-sm']) ?>
                <?= Html::endForm() ?>
            <?php else: ?>
                <a href="<?= \yii\helpers\Url::to(['auth/login']) ?>" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container py-5">
    <!-- Departamentos -->
    <div class="row mb-5">
        <?php 
        $departments = [
            'sistemas' => ['name' => 'Sistemas', 'icon' => 'fas fa-desktop', 'color' => 'primary', 'desc' => 'Problemas de software, hardware y redes'],
            'mantenimiento' => ['name' => 'Mantenimiento', 'icon' => 'fas fa-wrench', 'color' => 'success', 'desc' => 'Reparaciones y mantenimiento de equipos'],
            'pcm' => ['name' => 'PCM', 'icon' => 'fas fa-cogs', 'color' => 'info', 'desc' => 'Gestión de procesos y mejora continua']
        ];
        
        foreach ($departments as $key => $dept): ?>
        <div class="col-md-4 mb-4">
            <div class="card dept-card h-100" onclick="selectDepartment('<?= $key ?>')">
                <div class="card-body text-center">
                    <div class="dept-icon bg-<?= $dept['color'] ?>">
                        <i class="<?= $dept['icon'] ?>"></i>
                    </div>
                    <h5 class="card-title"><?= $dept['name'] ?></h5>
                    <p class="card-text text-muted"><?= $dept['desc'] ?></p>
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
                    <?php $form = ActiveForm::begin(); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'email')->input('email') ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'telefono')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'comandancia')->dropDownList(
                                array_combine(Ticket::getComandanciaOptions(), Ticket::getComandanciaOptions()),
                                ['prompt' => 'Selecciona tu comandancia']
                            ) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'departamento')->dropDownList(
                                Ticket::getDepartamentoOptions(),
                                ['prompt' => 'Selecciona el departamento', 'id' => 'departamento']
                            ) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'prioridad')->dropDownList(
                                Ticket::getPrioridadOptions(),
                                ['options' => ['media' => ['selected' => true]]]
                            ) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'asunto')->textInput(['maxlength' => true, 'placeholder' => 'Describe brevemente el problema']) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'descripcion')->textarea(['rows' => 5, 'placeholder' => 'Proporciona todos los detalles posibles sobre el problema...']) ?>
                    </div>

                    <div class="form-group">
                        <?= Html::submitButton('<i class="fas fa-paper-plane me-2"></i> Crear Ticket', ['class' => 'btn btn-primary btn-lg w-100']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectDepartment(dept) {
    document.getElementById('departamento').value = dept;
    document.getElementById('departamento').focus();
}
</script>

<?php endif; ?>
