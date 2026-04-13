<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Application $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="application-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if ($model->isNewRecord) : ?>
        <?= $form->field($model, 'user_id')->hiddenInput(['value' => Yii::$app->user->id])->label(false) ?>
    <?php else : ?>
        <?= $form->field($model, 'user_id')->hiddenInput()->label(false) ?>
    <?php endif ?>

    <?php if (!Yii::$app->user->identity->isAdmin() && $model->isNewRecord) : ?>
        <?= $form->field($model, 'type_tech')->dropDownList(['Трактор' => 'Трактор', 'Погрузчик' => 'Погрузчик', 'Самосвал' => 'Самосвал',], ['prompt' => '']) ?>

        <?= $form->field($model, 'adress')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'start_date')->input('date') ?>

        <?= $form->field($model, 'start_time')->input('time') ?>

        <?= $form->field($model, 'work_hours')->textInput(['type' => 'number', 'min' => 1]) ?>

        <?= $form->field($model, 'payment')->dropDownList(['Наличными рублями' => 'Наличными рублями', 'Цифровыми рублями' => 'Цифровыми рублями',], ['prompt' => '']) ?>

        <?= $form->field($model, 'operator')->checkbox() ?>
    <?php endif ?>

    <?php if (Yii::$app->user->identity->isAdmin() && !$model->isNewRecord) : ?>
        <?= $form->field($model, 'status')->dropDownList(['Новая' => 'Новая', 'Принято' => 'Принято', 'Отказано' => 'Отказано', 'Выполнено' => 'Выполнено',], ['prompt' => '']) ?>
    <?php endif ?>

    <?php if (!Yii::$app->user->identity->isAdmin() && !$model->isNewRecord && $model->status === 'Выполнено') : ?>
        <?= $form->field($model, 'feedback')->textarea(['rows' => 6]) ?>
    <?php endif ?>

    <?php if (Yii::$app->user->identity->isAdmin() && $model->status === 'Отказано') : ?>
        <?= $form->field($model, 'reject_reason')->textarea(['rows' => 6]) ?>
    <?php endif ?>

    <div class="form-group">
        <?= Html::submitButton('Отправить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>