<?php

namespace app\managers;

use app\models\Book;
use RuntimeException;

class BookManager
{
    public function delete(Book $book): void
    {
        if (!$book->delete()) {
            throw new RuntimeException('Не удалось удалить книгу');
        }
    }

    public function save(Book $book): void
    {
        if (!$book->save()) {
            throw new RuntimeException('Не удалось сохранить книгу');
        }
    }
}
