<?php

use yii\db\Migration;

class m251021_125003_author_book_relation extends Migration
{
    private string $tableName = '{{%author_book}}';
    private string $authorFk = 'fk-author_book-author_id';
    private string $bookFk = 'fk-book-book_id';

    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable($this->tableName, [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'book_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            $this->authorFk,
            $this->tableName,
            'author_id',
            '{{%authors}}',
            'id',
        );

        $this->addForeignKey(
            $this->bookFk,
            $this->tableName,
            'book_id',
            '{{%books}}',
            'id',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropForeignKey($this->authorFk, $this->tableName);
        $this->dropForeignKey($this->bookFk, $this->tableName);

        $this->dropTable($this->tableName);
    }
}
