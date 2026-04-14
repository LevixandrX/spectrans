<?php

use app\models\Application;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ApplicationSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::$app->user->identity->isAdmin() ? 'Панель администратора' : 'Мои заявки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="application-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php
        if (!Yii::$app->user->identity->isAdmin()) {
            echo Html::a('Создать заявку', ['create'], ['class' => 'btn btn-success']);
        }
        ?>

    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'user_id',
                'value' => 'user.username',
                'visible' => Yii::$app->user->identity->isAdmin(),
                'label' => 'Пользователь'
            ],
            'type_tech',
            'adress',
            'start_date',
            'start_time',
            'work_hours',
            'payment',
            //'operator',
            'status',
            //'feedback:ntext',
            //'reject_reason:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Application $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => true,
                    'update' => function ($model) {
                        return Yii::$app->user->identity->isAdmin() || (!Yii::$app->user->identity->isAdmin() && $model->status === 'Выполнено');
                    },
                    'delete' => function ($model) {
                        return !Yii::$app->user->identity->isAdmin() && $model->status === 'Новая';
                    }
                ]
            ],
        ],
    ]); ?>


</div>