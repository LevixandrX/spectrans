<?php

use yii\bootstrap5\Carousel;
use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = Html::encode(Yii::$app->name);
?>
<div class="site-index">
    <div class="mb-4">
        <?php
        echo Carousel::widget([
            'items' => [
                Html::img('@web/images/99858cfc-199b-4c0e-a2ee-41dcfb5df8a6.jpg', ['class' => 'd-block w-100', 'alt' => 'Спецтехника']),
                Html::img('@web/images/rym0o38jbkertd65lsmcduy36gshs3ih.jpg', ['class' => 'd-block w-100', 'alt' => 'Работы на объекте']),
                Html::img('@web/images/161f076a31784287ea2312159e5405bf.jpeg', ['class' => 'd-block w-100', 'alt' => 'Техника в аренду']),
            ],
            'options' => [
                'id' => 'mainCarousel',
                'data' => [
                    'bs-ride' => 'carousel',
                    'bs-interval' => '3000',
                ],
            ],
            'crossfade' => true,
        ]);
        ?>
    </div>

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4 rubik text-primary">Добро пожаловать на Портал «Спец.техника»!</h1>

        <p class="lead">Надёжный и удобный сервис для бронирования специальной техники. Начните бронирование прямо сейчас!</p>

        <p><a class="btn btn-lg btn-success" href="application/create">Подать заявку</a></p>
    </div>

    <div class="body-content">
        <h2 class="text-center mb-4">Каталог уникальных предложений</h2>

        <div class="row">
            <div class="col-lg-4 mb-3">
                <p><?= Html::img('@web/images/8602198790.jpg', ['class' => 'd-block w-100 catalog rounded mb-2', 'alt' => 'Трактор']) ?></p>
                <h2>Трактор «Старт»</h2>
                <p>Подходит для уборки и земляных работ. Удобный пакет для небольших задач</p>
                <p><?= Html::a('Оформить заявку', ['application/create'], ['class' => 'btn btn-outline-secondary']) ?></p>
            </div>
            <div class="col-lg-4 mb-3">
                <p><?= Html::img('@web/images/voditel_pogruzchika.jpg', ['class' => 'd-block w-100 catalog rounded mb-2', 'alt' => 'Погрузчик']) ?></p>
                <h2>Погрузчик «Город»</h2>
                <p>Для складов и стройплощадок. Быстрая подача и комфортная работа по часам</p>
                <p><?= Html::a('Оформить заявку', ['application/create'], ['class' => 'btn btn-outline-secondary']) ?></p>
            </div>
            <div class="col-lg-4">
                <p><?= Html::img('@web/images/skolko-mozhno-zarabotat-na-svoem-samosvale.jpg', ['class' => 'd-block w-100 catalog rounded mb-2', 'alt' => 'Самосвал']) ?></p>
                <h2>Самосвал «Профи»</h2>
                <p>Для вывоза грунта и перевозки материалов. Практичное решение для объекта</p>
                <p><?= Html::a('Оформить заявку', ['application/create'], ['class' => 'btn btn-outline-secondary']) ?></p>
            </div>
        </div>

        <h2 class="text-center mt-5 mb-5">Почему выбирают нас</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-5">
                <p><?= Html::img('@web/images/3853964.png', ['class' => 'advantage-icons', 'alt' => 'Быстро']) ?></p>
                <h4>Быстрое оформление</h4>
                <p>Заявка создаётся за пару минут</p>
            </div>
            <div class="col-md-4 mb-5">
                <p><?= Html::img('@web/images/4230731.png', ['class' => 'advantage-icons', 'alt' => 'Надежно']) ?></p>
                <h4>Проверенная техника</h4>
                <p>Работаем только с исправной спецтехникой</p>
            </div>
            <div class="col-md-4 mb-5">
                <p><?= Html::img('@web/images/TSeny-na-novuyu-spetsialnuyu-tehnikuNovyj-tekstovyj-dokument.svg', ['class' => 'advantage-icons', 'alt' => 'Цены']) ?></p>
                <h4>Понятные цены</h4>
                <p>Стоимость зависит от техники, часов и опций</p>
            </div>
        </div>

    </div>
</div>