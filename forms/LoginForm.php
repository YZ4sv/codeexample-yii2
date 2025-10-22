<?php

namespace app\forms;

use yii\base\Model;

class LoginForm extends Model
{
    /** @var string */
    public $username;
    /** @var string */
    public $password;
    /** @var bool */
    public $rememberMe = true;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            [['username', 'password'], 'string'],
            [['rememberMe'], 'boolean'],
        ];
    }
}
