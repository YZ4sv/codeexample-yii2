<?php

namespace app\repositories;

use app\models\Subscription;
use yii\db\ActiveQuery;

class SubscriptionRepository
{
    /**
     * @param int[] $authorIds
     * @return ActiveQuery
     */
    public function getAllQueryByAuthorIds(array $authorIds): ActiveQuery
    {
        return Subscription::find()
            ->with(['author'])
            ->where(['author_id' => $authorIds]);
    }
}
