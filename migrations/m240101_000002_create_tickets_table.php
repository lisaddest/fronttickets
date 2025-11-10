<?php

use yii\db\Migration;

class m240101_000002_create_tickets_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%tickets}}', [
            'id' => $this->string(20)->notNull(),
            'nombre' => $this->string(100)->notNull(),
            'email' => $this->string(100)->notNull(),
            'telefono' => $this->string(20),
            'comandancia' => $this->string(100)->notNull(),
            'departamento' => $this->string(50)->notNull(),
            'asunto' => $this->string(255)->notNull(),
            'descripcion' => $this->text()->notNull(),
            'prioridad' => $this->string(20)->notNull()->defaultValue('media'),
            'estado' => $this->string(20)->notNull()->defaultValue('sin_evaluar'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addPrimaryKey('pk_tickets', '{{%tickets}}', 'id');
    }

    public function safeDown()
    {
        $this->dropTable('{{%tickets}}');
    }
}
