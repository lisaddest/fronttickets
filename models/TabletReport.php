<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class TabletReport extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%tablet_reports}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['numero_inventario', 'diagnostico', 'recomendaciones'], 'required'],
            [['diagnostico', 'recomendaciones'], 'string'],
            [['numero_inventario'], 'string', 'max' => 50],
            [['user_id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'numero_inventario' => 'Número de Inventario',
            'diagnostico' => 'Diagnóstico del Dispositivo',
            'recomendaciones' => 'Recomendaciones',
            'user_id' => 'Usuario',
            'created_at' => 'Creado',
            'updated_at' => 'Actualizado',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
