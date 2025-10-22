<?php

namespace app\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%authors}}".
 *
 * @property int $id
 * @property string $first_name
 * @property string|null $middle_name
 * @property string $last_name
 *
 * @property AuthorBook[] $authorBooks
 */
class Author extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%authors}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['middle_name'], 'default', 'value' => null],
            [['first_name', 'last_name'], 'required'],
            [['first_name', 'middle_name', 'last_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'last_name' => 'Last Name',
        ];
    }

    /**
     * Gets query for [[AuthorBooks]].
     *
     * @return ActiveQuery
     */
    public function getAuthorBooks(): ActiveQuery
    {
        return $this->hasMany(AuthorBook::class, ['author_id' => 'id']);
    }

    public function getFullName(): string
    {
        $data = [$this->first_name, $this->middle_name, $this->last_name];
        array_filter($data);
        $fullName = implode(' ', $data);

        if (empty($fullName)) {
            return '-';
        }

        return $fullName;
    }
}
