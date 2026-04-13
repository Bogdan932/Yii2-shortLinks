<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%links}}`.
 */
class m260410_082747_create_links_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('{{%links}}', [
            'id' => $this->bigPrimaryKey(),
            'originalUrl' => $this->string()->notNull()->unique(),
            'shortUrl' => $this->string()->notNull()->unique(),
            'createdAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP()'),
            'updatedAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP()'),
            'deletedAt' => $this->timestamp(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable('{{%links}}');
    }
}
