<?php

namespace app\repositories;

use app\models\Author;
use app\models\AuthorBook;
use app\models\Book;
use yii\db\Expression;
use yii\db\Query;
use yii\web\NotFoundHttpException;

class AuthorRepository
{
    public function findOneById(int $id): ?Author
    {
        return Author::find()
            ->where(['id' => $id])
            ->one();
    }

    public function getOneById(int $id): Author
    {
        $author = Author::find()
            ->where(['id' => $id])
            ->one();

        if ($author === null) {
            throw new NotFoundHttpException('Автор не найден');
        }

        return $author;
    }

    /**
     * @param string $fullName
     * @return Author[]
     */
    public function findAllByFullName(string $fullName): array
    {
        return Author::find()
            ->where(new Expression("MATCH(first_name, middle_name, last_name)
            AGAINST(:fullname IN NATURAL LANGUAGE MODE)"), [
                ':fullname' => $fullName,
            ])
            ->limit(20)
            ->all();
    }

    public function reportByYear(int $year): array
    {
        $query = (new Query())
            ->select([
                'count' => new Expression('COUNT(author_id)'),
                'author_id',
                'first_name' => 'a.first_name',
                'middle_name' => 'a.middle_name',
                'last_name' => 'a.last_name',
            ])
            ->from(AuthorBook::tableName())
            ->innerJoin(Book::tableName() . ' b', 'author_book.book_id = b.id AND b.release_year = :year', [
                ':year' => $year,
            ])
            ->leftJoin(Author::tableName() . ' a', 'author_book.author_id = a.id')
            ->groupBy('author_book.author_id')
            ->limit(10)
            ->orderBy(new Expression('COUNT(author_id) DESC'));

        return $query->all();
    }
}
