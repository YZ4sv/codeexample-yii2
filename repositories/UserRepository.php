<?php

namespace app\repositories;

use app\enum\UserStatusEnum;
use app\models\User;

class UserRepository
{
    public function findActiveByUsername($username): ?User
    {
        return User::find()
            ->where([
                'username' => $username,
                'status' => UserStatusEnum::ACTIVE->value,
            ])
            ->one();
    }
}
