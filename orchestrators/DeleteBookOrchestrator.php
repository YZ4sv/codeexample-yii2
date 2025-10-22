<?php

namespace app\orchestrators;

use app\forms\BookForm;
use app\managers\AuthorBookManager;
use app\managers\BookManager;
use app\models\Book;
use app\services\BookService;
use yii\helpers\ArrayHelper;

class DeleteBookOrchestrator
{
    public function __construct(
        private BookService $bookService,
        private AuthorBookManager $authorBookManager,
        private BookManager $bookManager,
    )
    {
    }

    public function delete(Book $book): void
    {
        $pagePhotoPath = $book->general_page_photo_path;

        $this->authorBookManager->deleteRelations($book->id, ArrayHelper::getColumn($book->authorBooks, 'author_id'));
        $this->bookManager->delete($book);
        $this->bookService->deleteFile($pagePhotoPath);
    }
}
