<?php

use yii\db\Migration;

class m240101_000001_create_users_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(50)->notNull()->unique(),
            'password' => $this->string(255)->notNull(),
            'name' => $this->string(100)->notNull(),
            'email' => $this->string(100)->notNull(),
            'role' => $this->string(20)->notNull()->defaultValue('user'),
            'auth_key' => $this->string(32),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // Insertar usuario admin por defecto
        $this->insert('{{%users}}', [
            'username' => 'admin',
            'password' => Yii::$app->security->generatePasswordHash('admin123'),
            'name' => 'Administrador',
            'email' => 'admin@sistema.com',
            'role' => 'admin',
            'auth_key' => Yii::$app->security->generateRandomString(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%users}}');
    }
}
