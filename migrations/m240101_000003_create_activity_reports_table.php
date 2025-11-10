<?php

use yii\db\Migration;

class m240101_000003_create_activity_reports_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%activity_reports}}', [
            'id' => $this->primaryKey(),
            'fecha' => $this->date()->notNull(),
            'area' => $this->string(100)->notNull(),
            'reporte' => $this->text()->notNull(),
            'resultados' => $this->text()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk_activity_reports_user', '{{%activity_reports}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_activity_reports_user', '{{%activity_reports}}');
        $this->dropTable('{{%activity_reports}}');
    }
}
