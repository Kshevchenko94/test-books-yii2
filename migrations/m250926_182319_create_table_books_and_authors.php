<?php

use yii\db\Migration;
use yii\db\Schema;

class m250926_182319_create_table_books_and_authors extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('books_and_authors', [
            'book_id' => Schema::TYPE_INTEGER,
            'author_id' => Schema::TYPE_INTEGER,
            'PRIMARY KEY (author_id, book_id)'
        ]);

        $this->addForeignKey(
            'fk_books_and_authors_book_id',
            'books_and_authors',
            'book_id',
            'books',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_books_and_authors_author_id',
            'books_and_authors',
            'author_id',
            'authors',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropForeignKey('fk_books_and_authors_book_id', 'books_and_authors');
        $this->dropForeignKey('fk_books_and_authors_author_id', 'books_and_authors');
        $this->dropTable('books_and_authors');
    }
}
