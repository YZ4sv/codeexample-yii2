<?php

use app\enum\UserRoleEnum;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Book $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Books', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (Yii::$app->user->can(UserRoleEnum::USER->value)) : ?>
    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>
    <?php endif; ?>

    <h2><?= $model->title ?></h2>

    <img src="<?= $model->general_page_photo_path ?>" alt="<?= $model->title ?>">

    <p>
        <?php foreach ($model->authors as $author): ?>
            <?= Html::a(
                $author->first_name . ' ' . $author->middle_name . ' ' . $author->last_name,
                ['author/view', 'id' => $author->id],
            ) ?>
        <?php endforeach; ?>
    </p>



</div>
