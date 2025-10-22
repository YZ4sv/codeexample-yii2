<?php

use yii\helpers\Html;
use yii\web\YiiAsset;
use yii\widgets\DetailView;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var app\models\Author $author */
/** @var \yii\data\ActiveDataProvider $bookDataProvider */

$this->title = $author->getFullName();
$this->params['breadcrumbs'][] = $this->title;
YiiAsset::register($this);
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>Книги автора:</p>
    <?= ListView::widget([
            'dataProvider' => $bookDataProvider,
            'options' => ['class' => 'row'],
            'itemOptions' => ['class' => 'col-lg-4 mb-3'],
            'itemView' => '../book/_index_item',
    ]) ?>
</div>
