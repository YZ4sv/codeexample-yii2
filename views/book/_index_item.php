<?php

use yii\helpers\Url;

/** @var \app\models\Book $model */
/** @var \yii\web\View $this */

?>

<h2><?= $model->title ?></h2>

<?php if ($model->general_page_photo_path !== null): ?>
    <img src="<?= $model->general_page_photo_path ?>" alt="<?= $model->title ?>">
<?php endif; ?>

<p>
    <?php
    $authors = [];
    foreach ($model->authors as $author) {
        $authors[] = $author->first_name . ' ' . $author->last_name;
    } ?>

    <?= implode(', ', $authors) ?>
</p>

<p>
    <a class="btn btn-outline-secondary" href="<?= Url::to(['book/view', 'id' => $model->id]) ?>">Просмотр</a>
</p>
