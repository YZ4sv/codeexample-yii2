<?php

namespace app\managers;

use app\models\Subscription;
use RuntimeException;

class SubscriptionManager
{
    public function delete(Subscription $book): void
    {
        if (!$book->delete()) {
            throw new RuntimeException('Не удалось удалить книгу');
        }
    }

    public function save(Subscription $book): void
    {
        if (!$book->save()) {
            throw new RuntimeException('Не удалось сохранить книгу');
        }
    }
}
