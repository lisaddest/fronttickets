<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\TabletReport;

class TabletController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->isAdmin();
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $model = new TabletReport();
        
        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Reporte de tablet creado correctamente');
                return $this->refresh();
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => TabletReport::find()->with('user'),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('index', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionDownloadWord($id)
    {
        $report = $this->findModel($id);
        
        $filename = 'reporte_tablet_' . $report->numero_inventario . '_' . date('Y-m-d') . '.doc';
        
        header('Content-Type: application/msword');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        echo '<html>';
        echo '<head><meta charset="UTF-8"></head>';
        echo '<body>';
        echo '<h1>REPORTE DE REPARACIÓN DE TABLET</h1>';
        echo '<hr>';
        echo '<p><strong>Número de Inventario:</strong> ' . htmlspecialchars($report->numero_inventario) . '</p>';
        echo '<p><strong>Fecha del Reporte:</strong> ' . date('d/m/Y', strtotime($report->created_at)) . '</p>';
        echo '<p><strong>Técnico:</strong> ' . htmlspecialchars($report->user->name) . '</p>';
        echo '<hr>';
        echo '<h2>DIAGNÓSTICO DEL DISPOSITIVO</h2>';
        echo '<p>' . nl2br(htmlspecialchars($report->diagnostico)) . '</p>';
        echo '<hr>';
        echo '<h2>RECOMENDACIONES</h2>';
        echo '<p>' . nl2br(htmlspecialchars($report->recomendaciones)) . '</p>';
        echo '<hr>';
        echo '<p><em>Reporte generado el ' . date('d/m/Y H:i:s') . '</em></p>';
        echo '</body>';
        echo '</html>';
        
        exit;
    }

    protected function findModel($id)
    {
        if (($model = TabletReport::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('El reporte solicitado no existe.');
    }
}
