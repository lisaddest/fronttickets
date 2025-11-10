<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\models\Ticket;

$this->title = 'Editar Ticket - ' . $ticket->id;
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Editar Ticket
                    </h4>
                    <small>ID: <?= $ticket->id ?></small>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['action' => ['admin/update-ticket', 'id' => $ticket->id]]); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'nombre')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'email')->input('email') ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'telefono')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($ticket, 'comandancia')->dropDownList(
                                array_combine(Ticket::getComandanciaOptions(), Ticket::getComandanciaOptions()),
                                ['prompt' => 'Selecciona tu comandancia']
                            ) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <?= $form->field($ticket, 'departamento')->dropDownList(
                                Ticket::getDepartamentoOptions(),
                                ['prompt' => 'Selecciona el departamento']
                            ) ?>
                        </div>
                        <div class="col-md-4 mb-3">
                            <?= $form->field($ticket, 'prioridad')->dropDownList(Ticket::getPrioridadOptions()) ?>
                        </div>
                        <div class="col-md-4 mb-3">
                            <?= $form->field($ticket, 'estado')->dropDownList(Ticket::getEstadoOptions()) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($ticket, 'asunto')->textInput(['maxlength' => true]) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($ticket, 'descripcion')->textarea(['rows' => 6]) ?>
                    </div>

                    <div class="d-flex gap-2">
                        <?= Html::submitButton('<i class="fas fa-save me-1"></i> Guardar Cambios', ['class' => 'btn btn-success']) ?>
                        <a href="<?= Url::to(['admin/view-ticket', 'id' => $ticket->id]) ?>" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                        <a href="<?= Url::to(['admin/tickets']) ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Volver a la Lista
                        </a>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
