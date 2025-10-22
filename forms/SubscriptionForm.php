<?php

namespace app\forms;

use app\models\Author;
use yii\base\Model;
use yii\db\ActiveRecord;

class SubscriptionForm extends Model
{
    /** @var string */
    public $phone;
    /** @var int */
    public $authorId;

    public function rules(): array
    {
        return [
            [['authorId', 'phone'], 'required'],
            ['phone', 'match', 'pattern' => '/^\+\d{11}$/'],
            ['authorId', 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
        ];
    }
}
