<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var int $year */
/** @var array $report */

$this->title = 'Топ авторов за ' . $year . ' год';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>Топы по годам:</p>
    <p>
        <?php for ($i = 1; $i < 11; $i++): ?>
            <?php $year = (((int)date('Y')) - $i); ?>
            <a href="<?= Url::to(['report/top', 'year' => $year]) ?>"><?= $year ?></a>
        <?php endfor; ?>
    </p>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Сколько книг</th>
                <th>Автор</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($report as $key => $item): ?>
        <tr>
            <td><?= ($key + 1) ?></td>
            <td><?= $item['count'] ?></td>
            <td>
                <a href="<?= Url::to(['author/view', 'id' => $item['author_id']]) ?>">
                    <?= $item['first_name'] ?> <?= $item['middle_name'] ?> <?= $item['last_name'] ?>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
