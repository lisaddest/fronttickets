<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\grid\GridView;

$this->title = 'Reportes de Tablets';
?>

<div class="container-fluid py-4">
    <div class="row">
        <!-- Formulario -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>
                        Nuevo Reporte de Tablet
                    </h5>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    
                    <?= $form->field($model, 'numero_inventario')->textInput(['maxlength' => true]) ?>
                    
                    <?= $form->field($model, 'diagnostico')->textarea(['rows' => 5]) ?>
                    
                    <?= $form->field($model, 'recomendaciones')->textarea(['rows' => 5]) ?>
                    
                    <div class="form-group">
                        <?= Html::submitButton('<i class="fas fa-save me-1"></i> Guardar Reporte', ['class' => 'btn btn-info w-100']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
        
        <!-- Lista de Reportes -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        Reportes de Tablets
                    </h5>
                </div>
                <div class="card-body">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            'numero_inventario',
                            [
                                'attribute' => 'diagnostico',
                                'format' => 'text',
                                'contentOptions' => ['style' => 'max-width: 200px; word-wrap: break-word;'],
                                'value' => function($model) {
                                    return substr($model->diagnostico, 0, 100) . '...';
                                }
                            ],
                            [
                                'attribute' => 'created_at',
                                'format' => ['datetime', 'php:d/m/Y H:i'],
                                'label' => 'Creado'
                            ],
                            [
                                'class' => 'yii\grid\ActionColumn',
                                'template' => '{download}',
                                'buttons' => [
                                    'download' => function ($url, $model, $key) {
                                        return Html::a('<i class="fas fa-file-word"></i>', 
                                            ['tablet/download-word', 'id' => $model->id], 
                                            ['class' => 'btn btn-primary btn-sm', 'title' => 'Descargar Word']);
                                    },
                                ],
                            ],
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>
