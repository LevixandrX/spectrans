<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Application $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Applications', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="application-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->identity->isAdmin()) { ?>
            <?= Html::a('Изменить статус', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php } ?>
        <?php if (!Yii::$app->user->identity->isAdmin() && $model->status == "Выполнено") { ?>
            <?= Html::a('Оставить отзыв', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php } ?>
        <?php if (!Yii::$app->user->identity->isAdmin() && $model->status == "Новая") { ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Удалить?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php } ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user.username',
                'label' => 'Пользователь',
            ],
            'type_tech',
            'adress',
            'start_date',
            'start_time',
            'work_hours',
            'payment',
            [
                'attribute' => 'operator',
                'value' => $model->operator ? 'Да' : 'Нет',
            ],
            'status',
            [
                'attribute' => 'feedback',
                'format' => 'ntext',
                'visible' => $model->status === 'Выполнено',
            ],
            [
                'attribute' => 'reject_reason',
                'format' => 'ntext',
                'visible' => $model->status === 'Отказано',
            ],
        ],
    ]) ?>

</div>