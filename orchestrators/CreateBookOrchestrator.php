<?php

namespace app\orchestrators;

use app\forms\BookForm;
use app\jobs\SubscriptionNotificationJob;
use app\managers\AuthorBookManager;
use app\models\Book;
use app\services\BookService;
use Yii;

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

        $this->addNotificationTask($form->authors);

        return $book;
    }

    public function addNotificationTask(array $authorIds)
    {
        Yii::$app->queue->push(new SubscriptionNotificationJob(['authorIds' => $authorIds]));
    }
}
