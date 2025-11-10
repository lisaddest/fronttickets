<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;
use app\models\Ticket;
use app\models\User;

class AdminController extends Controller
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
        return $this->redirect(['admin/statistics']);
    }

    public function actionStatistics()
    {
        $request = Yii::$app->request;
        
        $filters = [
            'departamento' => $request->get('departamento', 'todos'),
            'estado' => $request->get('estado', 'todos'),
            'fecha_desde' => $request->get('fecha_desde', ''),
            'fecha_hasta' => $request->get('fecha_hasta', ''),
        ];

        $query = Ticket::find();
        
        // Aplicar filtros
        if ($filters['departamento'] !== 'todos') {
            $query->andWhere(['departamento' => $filters['departamento']]);
        }
        
        if ($filters['estado'] !== 'todos') {
            $query->andWhere(['estado' => $filters['estado']]);
        }
        
        if (!empty($filters['fecha_desde'])) {
            $query->andWhere(['>=', 'created_at', $filters['fecha_desde']]);
        }
        
        if (!empty($filters['fecha_hasta'])) {
            $query->andWhere(['<=', 'created_at', $filters['fecha_hasta'] . ' 23:59:59']);
        }

        $tickets = $query->all();
        $stats = $this->calculateStats($tickets);
        $recentTickets = $query->orderBy(['created_at' => SORT_DESC])->limit(5)->all();
        $weeklyData = $this->getWeeklyTicketData($tickets);

        return $this->render('statistics', [
            'stats' => $stats,
            'filters' => $filters,
            'recentTickets' => $recentTickets,
            'weeklyData' => $weeklyData,
        ]);
    }

    public function actionTickets()
    {
        $request = Yii::$app->request;
        
        $query = Ticket::find();
        
        // Filtros
        if ($search = $request->get('search')) {
            $query->andWhere(['or',
                ['like', 'asunto', $search],
                ['like', 'nombre', $search],
                ['like', 'id', $search],
                ['like', 'descripcion', $search],
            ]);
        }
        
        if ($departamento = $request->get('departamento')) {
            if ($departamento !== 'todos') {
                $query->andWhere(['departamento' => $departamento]);
            }
        }
        
        if ($estado = $request->get('estado')) {
            if ($estado !== 'todos') {
                $query->andWhere(['estado' => $estado]);
            }
        }
        
        if ($comandancia = $request->get('comandancia')) {
            if ($comandancia !== 'todos') {
                $query->andWhere(['comandancia' => $comandancia]);
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);

        $comandancias = Ticket::find()->select('comandancia')->distinct()->column();

        return $this->render('tickets', [
            'dataProvider' => $dataProvider,
            'comandancias' => $comandancias,
            'filters' => $request->get(),
        ]);
    }

    public function actionViewTicket($id)
    {
        $ticket = $this->findTicket($id);
        
        return $this->render('view-ticket', [
            'ticket' => $ticket,
        ]);
    }

    public function actionEditTicket($id)
    {
        $ticket = $this->findTicket($id);
        
        if ($ticket->load(Yii::$app->request->post()) && $ticket->save()) {
            Yii::$app->session->setFlash('success', 'Ticket actualizado correctamente');
            return $this->redirect(['view-ticket', 'id' => $ticket->id]);
        }

        return $this->render('edit-ticket', [
            'ticket' => $ticket,
        ]);
    }

    public function actionUpdateTicket($id)
    {
        $ticket = $this->findTicket($id);
        
        if ($ticket->load(Yii::$app->request->post()) && $ticket->save()) {
            Yii::$app->session->setFlash('success', 'Ticket actualizado correctamente');
            return $this->redirect(['view-ticket', 'id' => $ticket->id]);
        }

        return $this->render('edit-ticket', [
            'ticket' => $ticket,
        ]);
    }

    public function actionDeleteTicket($id)
    {
        $ticket = $this->findTicket($id);
        $ticket->delete();
        
        Yii::$app->session->setFlash('success', 'Ticket eliminado correctamente');
        return $this->redirect(['tickets']);
    }

    public function actionUpdateStatus()
    {
        $request = Yii::$app->request;
        
        if ($request->isPost) {
            $ticketId = $request->post('ticket_id');
            $newStatus = $request->post('nuevo_estado');
            
            $ticket = $this->findTicket($ticketId);
            $ticket->estado = $newStatus;
            
            if ($ticket->save()) {
                Yii::$app->session->setFlash('success', 'Estado actualizado correctamente');
            } else {
                Yii::$app->session->setFlash('error', 'Error al actualizar el estado');
            }
        }
        
        return $this->redirect(['tickets']);
    }

    protected function findTicket($id)
    {
        if (($model = Ticket::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('El ticket solicitado no existe.');
    }

    private function calculateStats($tickets)
    {
        $stats = [
            'total' => count($tickets),
            'pendientes' => 0,
            'atendidos' => 0,
            'cancelados' => 0,
            'sinEvaluar' => 0,
            'sistemas' => 0,
            'mantenimiento' => 0,
            'pcm' => 0,
        ];

        foreach ($tickets as $ticket) {
            switch ($ticket->estado) {
                case 'pendiente':
                    $stats['pendientes']++;
                    break;
                case 'atendido':
                    $stats['atendidos']++;
                    break;
                case 'cancelado':
                    $stats['cancelados']++;
                    break;
                case 'sin_evaluar':
                    $stats['sinEvaluar']++;
                    break;
            }

            switch ($ticket->departamento) {
                case 'sistemas':
                    $stats['sistemas']++;
                    break;
                case 'mantenimiento':
                    $stats['mantenimiento']++;
                    break;
                case 'pcm':
                    $stats['pcm']++;
                    break;
            }
        }

        return $stats;
    }

    private function getWeeklyTicketData($tickets)
    {
        $weeklyData = [];
        $weeks = [];
        
        // Obtener últimas 8 semanas
        for ($i = 7; $i >= 0; $i--) {
            $startOfWeek = date('Y-m-d', strtotime("-{$i} weeks monday"));
            $endOfWeek = date('Y-m-d', strtotime("-{$i} weeks sunday"));
            $weekLabel = date('d/m', strtotime($startOfWeek)) . ' - ' . date('d/m', strtotime($endOfWeek));
            
            $weeks[] = $weekLabel;
            
            $count = 0;
            foreach ($tickets as $ticket) {
                $ticketDate = date('Y-m-d', strtotime($ticket->created_at));
                if ($ticketDate >= $startOfWeek && $ticketDate <= $endOfWeek) {
                    $count++;
                }
            }
            
            $weeklyData[] = $count;
        }
        
        return [
            'labels' => $weeks,
            'data' => $weeklyData
        ];
    }
}
