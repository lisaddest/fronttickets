<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\ActivityReport;

class ActivityController extends Controller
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
        $model = new ActivityReport();
        
        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Reporte de actividad creado correctamente');
                return $this->refresh();
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => ActivityReport::find()->with('user'),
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

    public function actionDownloadExcel()
    {
        $reports = ActivityReport::find()->with('user')->all();
        
        $filename = 'reporte_actividades_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados
        fputcsv($output, ['Fecha', 'Área', 'Reporte', 'Resultados/Observaciones', 'Usuario', 'Fecha Creación'], ';');
        
        // Datos
        foreach ($reports as $report) {
            fputcsv($output, [
                $report->fecha,
                $report->area,
                $report->reporte,
                $report->resultados,
                $report->user->name,
                $report->created_at
            ], ';');
        }
        
        fclose($output);
        exit;
    }
}
