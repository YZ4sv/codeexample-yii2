<?php

namespace app\services;

use app\forms\SubscriptionForm;
use app\managers\SubscriptionManager;
use app\models\Subscription;

class SubscriptionService
{
    public function __construct(private SubscriptionManager $subscriptionManager)
    {
    }

    public function createFromForm(SubscriptionForm $form): Subscription
    {
        $subscription = new Subscription();

        $subscription->phone_number = $form->phone;
        $subscription->author_id = $form->authorId;

        $this->subscriptionManager->save($subscription);

        return $subscription;
    }
}
