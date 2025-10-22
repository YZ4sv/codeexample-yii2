<?php

namespace app\services;

use app\clients\SmspilotClient;
use Yii;

class SmspilotService
{
    public function __construct(private SmspilotClient $client)
    {
    }

    public function sendSms(string $text, string $phone): bool
    {
        $response = $this->client->send($text, $this->preparePhone($phone));

        if (empty($response->data['error'])) {
            return true;
        }

        Yii::error($response->data['error'] . ' - phone: ' . $phone);

        return false;
    }

    private function preparePhone(string $phone): string
    {
        return str_replace('+', '', $phone);
    }
}
