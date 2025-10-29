<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscription}}`.
 */
class m251029_135153_create_subscription_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
		$this->createTable('{{%subscription}}', [
			'id' => $this->primaryKey(),
			'guest_phone' => $this->string(20)->notNull(),
			'author_id' => $this->integer()->notNull(),
			'created_at' => $this->integer()->notNull(),
		]);

		$this->addForeignKey(
			'fk-subscription-author',
			'{{%subscription}}',
			'author_id',
			'{{%author}}',
			'id',
			'CASCADE'
		);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
		$this->dropForeignKey('fk-subscription-author', '{{%subscription}}');
		$this->dropTable('{{%subscription}}');
    }
}
