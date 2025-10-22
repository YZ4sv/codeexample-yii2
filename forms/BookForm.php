<?php

namespace app\forms;

use app\models\Author;
use app\models\Book;
use yii\base\Model;
use yii\web\UploadedFile;

class BookForm extends Model
{
    /** @var string */
    public $title;
    /** @var int */
    public $releaseYear;
    /** @var string */
    public $isbn;
    /** @var int[] */
    public $authors;
    /** @var UploadedFile */
    public $generalPagePhotoFile;

    public function rules(): array
    {
        return [
            [['title'], 'string', 'max' => 255],
            [['releaseYear'], 'integer', 'min' => 1, 'max' => date('Y')],
            [['isbn'], 'string', 'min' => 13, 'max' => 13],
            [['isbn'], 'unique', 'targetClass' => Book::class, 'targetAttribute' => ['isbn' => 'isbn']],
            ['authors', 'each', 'rule' => ['integer']],
            ['authors', 'each', 'rule' => ['exist', 'targetClass' => Author::class, 'targetAttribute' => 'id']],
            [['generalPagePhotoFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg'],
        ];
    }
}
