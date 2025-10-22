<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%books}}`.
 */
class m251021_121438_create_books_table extends Migration
{
    private string $tableName = '{{%books}}';
    private string $createdByFk = 'fk-books-created_by';
    private string $updatedByFk = 'fk-books-updated_by';
    private string $indexReleaseYear = 'i-books-release_year';

    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable($this->tableName, [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'release_year' => $this->smallInteger()->unsigned()->notNull(),
            'isbn' => $this->bigInteger()->unique()->notNull(),
            'general_page_photo_path' => $this->string(),
            'created_at' => $this->timestamp()->notNull(),
            'updated_at' => $this->timestamp()->notNull(),
            'created_by' => $this->integer()->notNull(),
            'updated_by' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            $this->createdByFk,
            $this->tableName,
            'created_by',
            '{{%users}}',
            'id',
        );

        $this->addForeignKey(
            $this->updatedByFk,
            $this->tableName,
            'updated_by',
            '{{%users}}',
            'id',
        );

        $this->createIndex(
            $this->indexReleaseYear,
            $this->tableName,
            'release_year'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropForeignKey($this->createdByFk, $this->tableName);
        $this->dropForeignKey($this->updatedByFk, $this->tableName);

        $this->dropTable($this->tableName);
    }
}
