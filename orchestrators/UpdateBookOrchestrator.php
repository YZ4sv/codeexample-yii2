<?php

namespace app\orchestrators;

use app\forms\BookForm;
use app\managers\AuthorBookManager;
use app\models\Book;
use app\services\BookService;
use yii\helpers\ArrayHelper;

class UpdateBookOrchestrator
{
    public function __construct(
        private BookService $bookService,
        private AuthorBookManager $authorBookManager,
    )
    {
    }

    public function updateFromForm(Book $book, BookForm $form): Book
    {
        $book = $this->bookService->updateFromForm($book, $form);
        $currentAuthorIds = ArrayHelper::getColumn($book->authorBooks, 'author_id');
        $deleteAuthorIds = array_diff($currentAuthorIds, $form->authors);
        $createAuthorIds = array_diff($currentAuthorIds, $form->authors);

        $this->authorBookManager->deleteRelations($book->id, $deleteAuthorIds);

        foreach ($createAuthorIds as $authorId) {
            $this->authorBookManager->createRelation($authorId, $book->primaryKey);
        }

        return $book;
    }
}
