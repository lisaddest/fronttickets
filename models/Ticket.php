<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Ticket extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%tickets}}';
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
            [['nombre', 'email', 'comandancia', 'departamento', 'asunto', 'descripcion'], 'required'],
            [['descripcion'], 'string'],
            [['nombre'], 'string', 'max' => 100],
            [['email'], 'string', 'max' => 100],
            [['email'], 'email'],
            [['telefono'], 'string', 'max' => 20],
            [['comandancia'], 'string', 'max' => 100],
            [['departamento'], 'string', 'max' => 50],
            [['asunto'], 'string', 'max' => 255],
            [['prioridad'], 'in', 'range' => ['baja', 'media', 'alta', 'urgente']],
            [['estado'], 'in', 'range' => ['sin_evaluar', 'pendiente', 'atendido', 'cancelado']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre' => 'Nombre Completo',
            'email' => 'Email',
            'telefono' => 'Teléfono',
            'comandancia' => 'Comandancia',
            'departamento' => 'Departamento',
            'asunto' => 'Asunto',
            'descripcion' => 'Descripción',
            'prioridad' => 'Prioridad',
            'estado' => 'Estado',
            'created_at' => 'Fecha de Creación',
            'updated_at' => 'Última Actualización',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord && empty($this->id)) {
                $this->id = 'TK-' . substr(time(), -6);
            }
            return true;
        }
        return false;
    }

    public static function getEstadoOptions()
    {
        return [
            'sin_evaluar' => 'Sin Evaluar',
            'pendiente' => 'Pendiente',
            'atendido' => 'Atendido',
            'cancelado' => 'Cancelado',
        ];
    }

    public static function getPrioridadOptions()
    {
        return [
            'baja' => 'Baja',
            'media' => 'Media',
            'alta' => 'Alta',
            'urgente' => 'Urgente',
        ];
    }

    public static function getDepartamentoOptions()
    {
        return [
            'sistemas' => 'Sistemas',
            'mantenimiento' => 'Mantenimiento',
            'pcm' => 'PCM',
        ];
    }

    public static function getComandanciaOptions()
    {
        return [
            'Comandancia General',
            'Comandancia Norte',
            'Comandancia Sur',
            'Comandancia Este',
            'Comandancia Oeste',
            'Comandancia Central'
        ];
    }

    public function getEstadoLabel()
    {
        $options = self::getEstadoOptions();
        return $options[$this->estado] ?? $this->estado;
    }

    public function getPrioridadLabel()
    {
        $options = self::getPrioridadOptions();
        return $options[$this->prioridad] ?? $this->prioridad;
    }

    public function getDepartamentoLabel()
    {
        $options = self::getDepartamentoOptions();
        return $options[$this->departamento] ?? $this->departamento;
    }
}
