<?php

use yii\db\Migration;

class m240101_000004_create_tablet_reports_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%tablet_reports}}', [
            'id' => $this->primaryKey(),
            'numero_inventario' => $this->string(50)->notNull(),
            'diagnostico' => $this->text()->notNull(),
            'recomendaciones' => $this->text()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk_tablet_reports_user', '{{%tablet_reports}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_tablet_reports_user', '{{%tablet_reports}}');
        $this->dropTable('{{%tablet_reports}}');
    }
}
