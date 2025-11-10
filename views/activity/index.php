<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use app\models\ActivityReport;

$this->title = 'Registro de Actividades';
?>

<div class="container-fluid py-4">
    <div class="row">
        <!-- Formulario -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>
                        Nuevo Reporte de Actividad
                    </h5>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    
                    <?= $form->field($model, 'fecha')->input('date') ?>
                    
                    <?= $form->field($model, 'area')->dropDownList(ActivityReport::getAreaOptions(), ['prompt' => 'Selecciona el área']) ?>
                    
                    <?= $form->field($model, 'reporte')->textarea(['rows' => 4]) ?>
                    
                    <?= $form->field($model, 'resultados')->textarea(['rows' => 4]) ?>
                    
                    <div class="form-group">
                        <?= Html::submitButton('<i class="fas fa-save me-1"></i> Guardar Reporte', ['class' => 'btn btn-success w-100']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
        
        <!-- Lista de Reportes -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        Reportes de Actividades
                    </h5>
                    <a href="<?= Url::to(['activity/download-excel']) ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel me-1"></i>
                        Descargar Excel
                    </a>
                </div>
                <div class="card-body">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            [
                                'attribute' => 'fecha',
                                'format' => ['date', 'php:d/m/Y'],
                            ],
                            [
                                'attribute' => 'area',
                                'value' => function($model) {
                                    $areas = ActivityReport::getAreaOptions();
                                    return $areas[$model->area] ?? $model->area;
                                }
                            ],
                            [
                                'attribute' => 'reporte',
                                'format' => 'text',
                                'contentOptions' => ['style' => 'max-width: 200px; word-wrap: break-word;'],
                                'value' => function($model) {
                                    return substr($model->reporte, 0, 100) . '...';
                                }
                            ],
                            [
                                'attribute' => 'created_at',
                                'format' => ['datetime', 'php:d/m/Y H:i'],
                                'label' => 'Creado'
                            ],
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>
