<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscription}}`.
 */
class m251022_170903_create_subscription_table extends Migration
{
    private string $tableName = '{{%subscription}}';
    private string $authorFk = 'fk_subscription_author_id';

    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable($this->tableName, [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone_number' => $this->string(20)->notNull(),
            'created_at' => $this->timestamp()->notNull(),
            'created_ip' => $this->bigInteger()->notNull(),
        ]);

        $this->addForeignKey(
            $this->authorFk,
            $this->tableName,
            'author_id',
            'authors',
            'id',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropForeignKey($this->authorFk, $this->tableName);

        $this->dropTable($this->tableName);
    }
}
