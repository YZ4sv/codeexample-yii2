<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%authors}}`.
 */
class m251021_123043_create_authors_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('{{%authors}}', [
            'id' => $this->primaryKey(),
            'first_name' => $this->string()->notNull(),
            'middle_name' => $this->string()->null(),
            'last_name' => $this->string()->notNull(),
        ]);

        Yii::$app->db->createCommand()
            ->setRawSql('ALTER TABLE authors ADD FULLTEXT(first_name, middle_name, last_name);')
            ->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable('{{%authors}}');
    }
}
