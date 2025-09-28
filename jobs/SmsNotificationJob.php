<?php

namespace app\jobs;

use app\models\Book;
use app\models\Subscribe;
use Yii;
use yii\base\BaseObject;
use yii\base\InvalidConfigException;
use yii\queue\JobInterface;

class SmsNotificationJob extends BaseObject implements JobInterface
{
    /** @var int $bookId */
    public int $bookId;

    /**
     * @inheritDoc
     * @throws InvalidConfigException
     */
    public function execute($queue): void
    {
        $book = Book::findOne($this->bookId);
        $subscribes = Subscribe::findAll([
            'author_id' => $book->getAuthors()->select('id')->column(),
            'is_active' => false,
        ]);

        foreach ($subscribes as $subscribe) {
            $message = sprintf(
                '%s, released a new book %s',
                $subscribe->name,
                $book->title
            );
            Yii::$app->sender->send($subscribe->phone, $message);
        }
    }
}
