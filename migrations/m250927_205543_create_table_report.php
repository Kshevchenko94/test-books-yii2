<?php

use yii\db\Migration;

class m250927_205543_create_table_report extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('{{%report}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'pub_year' => $this->integer()->notNull(),
            'total' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'author_id',
            '{{%report}}',
            'author_id',
            '{{%authors}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropForeignKey('author_id', '{{%report}}');
        $this->dropTable('{{%report}}');
    }

}
