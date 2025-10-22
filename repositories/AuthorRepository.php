<?php

namespace app\repositories;

use app\models\Author;
use yii\db\Expression;

class AuthorRepository
{
    public function findOneById(int $id): ?Author
    {
        return Author::find()
            ->where(['id' => $id])
            ->one();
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
}
