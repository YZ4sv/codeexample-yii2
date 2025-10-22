<?php

namespace app\services;

use app\forms\LoginForm;
use app\models\User;
use app\repositories\UserRepository;
use RuntimeException;
use Yii;

class LoginService
{
    public function __construct(private UserRepository $userRepository)
    {
    }

    public function login(LoginForm $form): bool
    {
        $user = $this->userRepository->findActiveByUsername($form->username);

        if (!$user) {
            throw new RuntimeException('User not found');
        }

        if (!$user->validatePassword($form->password)) {
            throw new RuntimeException('Wrong password');
        }

        return Yii::$app->user->login($user, $form->rememberMe ? 3600*24*30 : 0);
    }
}
