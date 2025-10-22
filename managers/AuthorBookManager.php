<?php

namespace app\managers;

use app\models\AuthorBook;
use RuntimeException;

class AuthorBookManager
{
    public function createRelation(int $authorId, int $bookId): void
    {
        $relation = new AuthorBook();

        $relation->author_id = $authorId;
        $relation->book_id = $bookId;

        if (!$relation->save()) {
            throw new RuntimeException('Cannot create relation');
        }
    }

    public function deleteRelations(int $bookId, array $authorIds): void
    {
        AuthorBook::deleteAll([
            'book_id' => $bookId,
            'author_id' => $authorIds,
        ]);
    }
}
