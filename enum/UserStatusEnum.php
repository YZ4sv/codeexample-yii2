<?php

namespace app\enum;

enum UserStatusEnum: int
{
    case DELETED = 0;
    case INACTIVE = 9;
    case ACTIVE = 10;
}
