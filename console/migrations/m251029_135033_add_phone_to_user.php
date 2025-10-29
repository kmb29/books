<?php

use yii\db\Migration;

class m251029_135033_add_phone_to_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
		$this->addColumn('{{%user}}', 'phone', $this->string(20));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
		$this->dropColumn('{{%user}}', 'phone');
    }
}
