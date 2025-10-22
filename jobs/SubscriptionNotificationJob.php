<?php

namespace app\jobs;

use app\models\Subscription;
use app\repositories\SubscriptionRepository;
use app\services\SmspilotService;
use Yii;
use yii\base\BaseObject;
use yii\queue\JobInterface;
use yii\queue\Queue;

class SubscriptionNotificationJob extends BaseObject implements JobInterface
{
    private const MESSAGE_TEMPLATE = 'У автора %s вышла новая книга';
    public array $authorIds = [];

    private SmspilotService $smspilotService;
    private SubscriptionRepository $subscriptionRepository;

    public function __construct($config = [])
    {
        parent::__construct($config);

        $this->smspilotService = Yii::createObject(SmspilotService::class);
        $this->subscriptionRepository = Yii::createObject(SubscriptionRepository::class);
    }

    public function execute(Queue $queue): void
    {
        $queue = $this->subscriptionRepository->getAllQueryByAuthorIds($this->authorIds);

        /** @var Subscription $subscription */
        foreach ($queue->each() as $subscription) {
            try {
                $this->smspilotService->sendSms(
                    sprintf(self::MESSAGE_TEMPLATE, $subscription->author->getFullName()),
                    $subscription->phone_number,
                );
            } catch (\Exception $exception) {
                Yii::error($exception->getMessage());
            }
        }
    }
}
