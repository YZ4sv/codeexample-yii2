<?php

namespace app\services;

use app\forms\BookForm;
use app\managers\BookManager;
use app\models\Book;
use Yii;
use yii\helpers\ArrayHelper;

class BookService
{
    public function __construct(private BookManager $bookManager)
    {
    }

    public function createFromForm(BookForm $form): Book
    {
        $book = new Book();
        $book->title = $form->title;
        $book->isbn = $form->isbn;
        $book->release_year = $form->releaseYear;

        if ($form->generalPagePhotoFile) {
            $book->general_page_photo_path = $this->saveFile($form);
        }

        $this->bookManager->save($book);

        return $book;
    }

    private function saveFile(BookForm $form): string
    {
        $webPath = '/images/books/' . uniqid() . '.' . $form->generalPagePhotoFile->extension;
        $form->generalPagePhotoFile->saveAs(Yii::getAlias('@app/web' . $webPath), false);

        return $webPath;
    }

    public function makeFormFromModel(Book $book): BookForm
    {
        $form = new BookForm();
        $form->title = $book->title;
        $form->isbn = $book->isbn;
        $form->releaseYear = $book->release_year;
        $form->authors = ArrayHelper::map($book->authors, 'id', 'fullName');

        return $form;
    }

    public function updateFromForm(Book $book, BookForm $form): Book
    {
        $book->title = $form->title;
        $book->isbn = $form->isbn;
        $book->release_year = $form->releaseYear;
        $oldImage = null;

        if ($form->generalPagePhotoFile) {
            $oldImage = $book->general_page_photo_path;
            $book->general_page_photo_path = $this->saveFile($form);
        }

        $this->bookManager->save($book);

        if ($oldImage !== null) {
            $this->deleteFile($oldImage);
        }

        return $book;
    }

    public function deleteFile(string $webPath): void
    {
        if (!unlink(Yii::getAlias('@app/web' . $webPath))) {
            Yii::warning("Could not delete book image: {$webPath}", __METHOD__);
        }
    }
}
