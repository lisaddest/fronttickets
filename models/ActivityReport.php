<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class ActivityReport extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%activity_reports}}';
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
            [['fecha', 'area', 'reporte', 'resultados'], 'required'],
            [['fecha'], 'date', 'format' => 'php:Y-m-d'],
            [['reporte', 'resultados'], 'string'],
            [['area'], 'string', 'max' => 100],
            [['user_id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fecha' => 'Fecha',
            'area' => 'Área',
            'reporte' => 'Reporte',
            'resultados' => 'Resultados/Observaciones',
            'user_id' => 'Usuario',
            'created_at' => 'Creado',
            'updated_at' => 'Actualizado',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public static function getAreaOptions()
    {
        return [
            'desarrollo_tecnologico' => 'Desarrollo Tecnológico',
            'sistemas' => 'Sistemas',
            'mantenimiento' => 'Mantenimiento',
            'pcm' => 'PCM',
        ];
    }
}
