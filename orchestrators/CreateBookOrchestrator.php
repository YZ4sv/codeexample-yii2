<?php

namespace app\orchestrators;

use app\forms\BookForm;
use app\managers\AuthorBookManager;
use app\models\Book;
use app\services\BookService;

class CreateBookOrchestrator
{
    public function __construct(
        private BookService $bookService,
        private AuthorBookManager $authorBookManager,
    )
    {
    }

    public function createFromForm(BookForm $form): Book
    {
        $book = $this->bookService->createFromForm($form);

        foreach ($form->authors as $authorId) {
            $this->authorBookManager->createRelation($authorId, $book->primaryKey);
        }

        return $book;
    }
}
