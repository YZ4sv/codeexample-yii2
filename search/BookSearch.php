<?php

declare(strict_types=1);

namespace app\search;

use app\models\AuthorBook;
use app\models\Book;
use yii\data\ActiveDataProvider;

class BookSearch extends Book
{
    /** @var null|int  */
    public $authorId = null;

    public function rules(): array
    {
        return [
            [['authorId'], 'integer'],
        ];
    }

    public function search($params, $formName = null): ActiveDataProvider
    {
        $query = Book::find()
            ->with(['authors']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if ($this->authorId !== null) {
            $authorSubQuery = AuthorBook::find()
             ->select(['book_id'])
             ->where(['author_id' => $this->authorId]);

            $query->andWhere(['id' => $authorSubQuery]);
        }

        return $dataProvider;
    }
}
