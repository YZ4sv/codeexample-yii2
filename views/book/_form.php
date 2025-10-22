<?php

use kartik\select2\Select2;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var \app\forms\BookForm $formModel */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="book-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($formModel, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($formModel, 'releaseYear')->textInput() ?>

    <?= $form->field($formModel, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($formModel, 'generalPagePhotoFile')->fileInput() ?>

    <?= $form->field($formModel, 'authors')->widget(Select2::class, [
//            'data' => $data,
            'options' => ['multiple' => true, 'placeholder' => 'Search for a author ...'],
            'pluginOptions' => [
                'allowClear' => true,
                'ajax' => [
                    'url' => Url::to(['author/ajax-search']),
                    'dataType' => 'json',
                ],
            ],
    ]); ?>


    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
