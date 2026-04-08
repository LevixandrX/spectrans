<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Application $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="application-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'type_tech')->dropDownList([ 'Трактор' => 'Трактор', 'Погрузчик' => 'Погрузчик', 'Самосвал' => 'Самосвал', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'adress')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'start_date')->textInput() ?>

    <?= $form->field($model, 'start_time')->textInput() ?>

    <?= $form->field($model, 'work_hours')->textInput() ?>

    <?= $form->field($model, 'payment')->dropDownList([ 'Наличными рублями' => 'Наличными рублями', 'Цифровыми рублями' => 'Цифровыми рублями', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'operator')->textInput() ?>

    <?= $form->field($model, 'status')->dropDownList([ 'Новая' => 'Новая', 'Принято' => 'Принято', 'Отказано' => 'Отказано', 'Выполнено' => 'Выполнено', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'feedback')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'reject_reason')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
