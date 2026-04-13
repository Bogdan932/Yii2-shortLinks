<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%redirects}}`.
 */
class m260410_084247_create_redirects_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('{{%redirects}}', [
            'id' => $this->bigPrimaryKey(),
            'linkId' => $this->bigInteger()->notNull(),
            'ip' => $this->string(45)->notNull(),
            'count' => $this->integer()->notNull()->defaultValue(0),
            'createdAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP()'),
            'updatedAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP()'),
            'deletedAt' => $this->timestamp(),
        ]);

        $this->addForeignKey(
            'fkRedirectsLinkId',
            'redirects',
            'linkId',
            'links',
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable('{{%redirects}}');
    }
}
