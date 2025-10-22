<?php

namespace app\repositories;

use app\models\Book;
use yii\web\NotFoundHttpException;

class BookRepository
{
    public function getOneById(int $id): Book
    {
        $model = Book::find()
            ->where(['id' => $id])
            ->with(['authors'])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException();
        }

        return $model;
    }
}
