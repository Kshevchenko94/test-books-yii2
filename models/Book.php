<?php

namespace app\models;

use app\jobs\SmsNotificationJob;
use Yii;
use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\Url;
use yii\web\UploadedFile;

/**
 * This is the model class for table "books".
 *
 * @property int $id
 * @property string $title
 * @property string|null $pub_year
 * @property string|null $description
 * @property string $isbn
 * @property string $photo_main
 *
 * @property Author[] $authors
 */
class Book extends ActiveRecord
{
    /** @var array $authors_id */
    public array $authors_id = [];

    /** @var string|null $image */
    public ?string $image = null;

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'books';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['description'], 'default', 'value' => null],
            [['title', 'isbn', 'authors_id'], 'required'],
            [['image'], 'image'],
            [['photo_main'], 'safe'],
            [['pub_year'], 'integer'],
            [['description'], 'string'],
            [['title', 'isbn'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'pub_year' => 'Pub Year',
            'description' => 'Description',
            'isbn' => 'Isbn',
            'photo_main' => 'Photo Main',
            'authors_id' => 'Authors',
        ];
    }

    /**
     * Gets query for [[Authors]].
     *
     * @return ActiveQuery
     * @throws InvalidConfigException
     */
    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])->viaTable('books_and_authors', ['book_id' => 'id']);
    }

    /**
     * @return string
     */
    public function getPhotoMainText(): string
    {
        return Url::home(true) . '/images/books/' . $this->photo_main;
    }

    /**
     * @param $insert
     * @return bool
     */
    public function beforeSave($insert): bool
    {
        if ($image = UploadedFile::getInstance($this, 'image')) {
            $dir = Yii::getAlias('@webroot') . '/images/books/';
            $this->photo_main = uniqid() . '.' . $image->extension;
            $image->saveAs($dir . $this->photo_main);
        }
        return parent::beforeSave($insert);
    }

    /**
     * @param $insert
     * @param $changedAttributes
     * @return void
     */
    public function afterSave($insert, $changedAttributes): void
    {
        parent::afterSave($insert, $changedAttributes);
        $this->saveAuthors();
        if ($insert) {
            Yii::$app->queue->push(new SmsNotificationJob([
                'bookId' => $this->id,
            ]));
        }
    }

    /**
     * @return void
     */
    public function afterFind(): void
    {
        $this->authors_id = $this->authors;
    }

    /**
     * @return array
     */
    public static function getReportBooks(): array
    {
        return Book::find()
            ->select('b_a.author_id, b.pub_year, COUNT(b_a.book_id) AS total_books')
            ->from(['b_a' => 'books_and_authors'])
            ->rightJoin('books b', 'b.id = b_a.book_id')
            ->groupBy('b_a.author_id, b.pub_year')
            ->orderBy('total_books DESC')
            ->limit(10)
            ->asArray()
            ->all();
    }

    /**
     * @return void
     */
    private function saveAuthors(): void
    {
        foreach ($this->authors_id as $author) {
            if (!BookAuthor::findOne(['book_id' => $this->id, 'author_id' => $author])) {
                $this->link('authors', Author::findOne($author));
            }
        }
    }

}
