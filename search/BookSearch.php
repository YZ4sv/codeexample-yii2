<?php

declare(strict_types=1);

namespace app\search;

use app\models\Book;
use yii\data\ActiveDataProvider;

class BookSearch extends Book
{
    public function rules(): array
    {
        return [];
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

        $query->andFilterWhere([
            'id' => $this->id,
            'release_year' => $this->release_year,
            'isbn' => $this->isbn,
            'has_in_stock' => $this->has_in_stock,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'general_page_photo_path', $this->general_page_photo_path]);

        return $dataProvider;
    }
}
