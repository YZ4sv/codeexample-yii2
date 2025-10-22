<?php

use yii\helpers\Html;
use yii\web\YiiAsset;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var app\models\Author $author */
/** @var \yii\data\ActiveDataProvider $bookDataProvider */
/** @var \app\forms\SubscriptionForm $subscriptionForm */

$this->title = $author->getFullName();
$this->params['breadcrumbs'][] = $this->title;
YiiAsset::register($this);
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>Подпишись на новые книги автора. Когда автор опубликует новую книгу, мы отправим тебе смс</p>

    <?php $form = ActiveForm::begin(['action' => ['subscription/subscribe']]); ?>

    <?= $form->field($subscriptionForm, 'phone')->textInput(['maxlength' => true]) ?>

    <?= $form->field($subscriptionForm, 'authorId')->hiddenInput()->label(false) ?>

    <div class="form-group">
        <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <p>Книги автора:</p>
    <?= ListView::widget([
            'dataProvider' => $bookDataProvider,
            'options' => ['class' => 'row'],
            'itemOptions' => ['class' => 'col-lg-4 mb-3'],
            'itemView' => '../book/_index_item',
    ]) ?>
</div>
