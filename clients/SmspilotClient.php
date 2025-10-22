<?php

namespace app\clients;

use Yii;
use yii\httpclient\Client;

class SmspilotClient
{
    private const API_ENDPOINT = 'https://smspilot.ru/api.php';

    public function send(string $text, string $to)
    {
        $client = new Client();

        $response = $client->createRequest()
            ->setUrl(self::API_ENDPOINT)
            ->setData([
                'send' => $text,
                'to' => $to,
                'apikey' => Yii::$app->params['smspilot']['key'],
            ])
            ->send();

        return $response;
    }
}
