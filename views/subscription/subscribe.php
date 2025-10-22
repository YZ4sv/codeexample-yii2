<?php

/** @var \app\forms\SubscriptionForm $formModel */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($formModel, 'phone')->textInput(['maxlength' => true]) ?>

<?= $form->field($formModel, 'authorId')->hiddenInput()->label(false) ?>

<div class="form-group">
    <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
