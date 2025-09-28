<?php

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Exception;

/**
 * This is the model class for table "report".
 *
 * @property int $id
 * @property int $author_id
 * @property int $pub_year
 * @property int $total
 *
 * @property Author $author
 */
class Report extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'report';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['author_id', 'pub_year', 'total'], 'required'],
            [['author_id', 'pub_year', 'total'], 'integer'],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'AuthorFullName' => 'Author',
            'pub_year' => 'Pub Year',
            'total' => 'Total',
        ];
    }

    /**
     * Gets query for [[Author]].
     *
     * @return ActiveQuery
     */
    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    /**
     * @return string
     */
    public function getAuthorFullName(): string
    {
        return $this->author->full_name;
    }

    /**
     * @return bool
     * @throws Exception
     */
    public function generateReport(): bool
    {
        foreach (Book::getReportBooks() as $book) {
            $model = new Report();
            $model->author_id = $book['author_id'];
            $model->pub_year = $book['pub_year'];
            $model->total = $book['total_books'];
            if (!$model->save()) {
                return false;
            }
        }
        return true;
    }

}
