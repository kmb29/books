<?php

namespace common\components;

use Yii;
use common\models\Subscription;

class SmsService
{
    public function notifyBookCreated($book)
    {
        $apiKey = Yii::$app->params['smspilotApiKey'];
        if (!$apiKey) return;

        foreach ($book->authors as $author) {
            $phones = Subscription::find()
                ->select('guest_phone')
                ->where(['author_id' => $author->id])
                ->column();

            if (empty($phones)) continue;

            $text = "Вышла новая книга автора {$author->name} - {$book->title}";
            $url = 'https://smspilot.ru/api.php?' . http_build_query([
                    'send' => $text,
                    'to' => implode(',', $phones),
                    'apikey' => $apiKey,
                    'format' => 'json',
                    'from' => 'bookstest',
                ]);

            $response = @file_get_contents($url);
            $data = json_decode($response, true);

            if (isset($data['send'])) {
                Yii::$app->session->setFlash('success', "Оповещение отправлено подписчикам автора {$author->name}");
            } elseif (isset($data['error']['description_ru'])) {
                Yii::$app->session->setFlash('error', "Ошибка при отправке SMS: " . $data['error']['description_ru']);
            }
        }
    }
}

