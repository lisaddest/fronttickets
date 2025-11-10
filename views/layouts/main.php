<?php

use app\assets\AppAsset;
use yii\helpers\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use yii\widgets\Breadcrumbs;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dept-card {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .dept-card:hover {
            transform: translateY(-5px);
        }
        .dept-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
        }
        .stat-card {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
        .ticket-card {
            transition: box-shadow 0.2s;
        }
        .ticket-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .success-animation {
            animation: fadeInUp 0.5s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
<?php $this->beginBody() ?>

<?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin() && Yii::$app->controller->id !== 'site'): ?>
<!-- Admin Header -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= \yii\helpers\Url::to(['site/index']) ?>">
            <i class="fas fa-home me-2"></i>
            Inicio
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= Yii::$app->controller->action->id === 'statistics' ? 'active' : '' ?>" 
                       href="<?= \yii\helpers\Url::to(['admin/statistics']) ?>">
                        <i class="fas fa-chart-bar me-1"></i>
                        Estadísticas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= Yii::$app->controller->action->id === 'tickets' ? 'active' : '' ?>" 
                       href="<?= \yii\helpers\Url::to(['admin/tickets']) ?>">
                        <i class="fas fa-list me-1"></i>
                        Solicitudes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= Yii::$app->controller->id === 'activity' ? 'active' : '' ?>" 
                       href="<?= \yii\helpers\Url::to(['activity/index']) ?>">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Registro Act
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= Yii::$app->controller->id === 'tablet' ? 'active' : '' ?>" 
                       href="<?= \yii\helpers\Url::to(['tablet/index']) ?>">
                        <i class="fas fa-tablet-alt me-1"></i>
                        Tablets
                    </a>
                </li>
            </ul>
            
            <div class="navbar-nav">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i>
                        <?= Html::encode(Yii::$app->user->identity->name) ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <?= Html::beginForm(['/auth/logout'], 'post', ['class' => 'mb-0']) ?>
                            <?= Html::submitButton('<i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión', ['class' => 'dropdown-item']) ?>
                            <?= Html::endForm() ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>

<div class="wrap">
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?= Yii::$app->session->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= Yii::$app->session->getFlash('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= $content ?>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
