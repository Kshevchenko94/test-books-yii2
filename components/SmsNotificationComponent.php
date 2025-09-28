<?php

namespace app\components;

use components\notifications\contracts\NotificationInterface;
use Yii;
use yii\base\Component;

class SmsNotificationComponent extends Component implements NotificationInterface
{
    const SENDER = 'INFORM';

    /**
     * @inheritDoc
     */
    public function send(string $to, string $body): bool
    {
        $url = sprintf(
            'https://smspilot.ru/api.php?send=%s&to=%s&from=%s&apikey=%s&format=json',
            urlencode($body),
            urlencode($to),
            self::SENDER,
            Yii::$app->params['apikey']
        );

        $json = file_get_contents($url);
        $j = json_decode($json);

        return (bool)$j->error;
    }
}
