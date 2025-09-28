<?php

use yii\db\Migration;

class m250927_170613_create_table_subscribe extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('{{%subscribe}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'phone' => $this->string()->notNull(),
            'author_id' => $this->integer()->notNull(),
            'created_at' => $this->dateTime(),
            'is_active' => $this->boolean()->notNull()->defaultValue(0),
        ]);

        $this->createIndex(
            'idx-{{%subscribe}}-author_id-phone',
            '{{%subscribe}}',
            ['author_id', 'phone'],
            true
        );

        $this->addForeignKey(
            'fk_{{%subscribe}}_author',
            '{{%subscribe}}',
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
        $this->dropForeignKey('fk_sign_author', '{{%subscribe}}');
        $this->dropTable('{{%subscribe}}');
    }
}
