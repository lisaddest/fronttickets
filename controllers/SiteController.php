<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\Ticket;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create-ticket' => ['POST'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionIndex()
    {
        $model = new Ticket();
        $showSuccess = false;
        $ticketNumber = '';

        if (Yii::$app->session->hasFlash('ticket_created')) {
            $showSuccess = true;
            $ticketNumber = Yii::$app->session->getFlash('ticket_created');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('ticket_created', $model->id);
            return $this->redirect(['site/index', 'success' => 1]);
        }

        return $this->render('index', [
            'model' => $model,
            'showSuccess' => $showSuccess,
            'ticketNumber' => $ticketNumber,
        ]);
    }

    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;
        if ($exception !== null) {
            return $this->render('error', ['exception' => $exception]);
        }
    }
}
