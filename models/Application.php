<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "application".
 *
 * @property int $id
 * @property int $user_id
 * @property string $type_tech
 * @property string $adress
 * @property string $start_date
 * @property string $start_time
 * @property int $work_hours
 * @property string $payment
 * @property int $operator
 * @property string $status
 * @property string $feedback
 * @property string $reject_reason
 *
 * @property User $user
 */
class Application extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TYPE_TECH_TRAKTOR = 'Трактор';
    const TYPE_TECH_POGRUZCIK = 'Погрузчик';
    const TYPE_TECH_SAMOSVAL = 'Самосвал';
    const PAYMENT_NALICNYMI_RUBLAMI = 'Наличными рублями';
    const PAYMENT_CIFROVYMI_RUBLAMI = 'Цифровыми рублями';
    const STATUS_NOVAA = 'Новая';
    const STATUS_PRINATO = 'Принято';
    const STATUS_OTKAZANO = 'Отказано';
    const STATUS_VYPOLNENO = 'Выполнено';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'application';
    }

    public function formName()
    {
        return '';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 'Новая'],
            [['feedback'], 'default', 'value' => ''],
            [['reject_reason'], 'default', 'value' => ''],
            [
                ['reject_reason'],
                'required',
                'when' => function ($model) {
                    return $model->status === 'Отказано';
                },
                'message' => 'Укажите причину отказа'
            ],
            [['user_id', 'type_tech', 'adress', 'start_date', 'start_time', 'work_hours', 'payment', 'operator'], 'required'],
            [['user_id', 'operator'], 'integer'],
            [['work_hours'], 'integer', 'min' => 1],
            [['type_tech', 'payment', 'status', 'feedback', 'reject_reason'], 'string'],
            [['start_date', 'start_time'], 'safe'],
            [['adress'], 'string', 'max' => 255],
            ['type_tech', 'in', 'range' => array_keys(self::optsTypeTech())],
            ['payment', 'in', 'range' => array_keys(self::optsPayment())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'ID пользователя',
            'type_tech' => 'Вид техники',
            'adress' => 'Адрес работ',
            'start_date' => 'Дата начала',
            'start_time' => 'Время начала',
            'work_hours' => 'Продолжительность работ (в часах)',
            'payment' => 'Способ оплаты',
            'operator' => 'Наличие оператора',
            'status' => 'Статус',
            'feedback' => 'Отзыв',
            'reject_reason' => 'Причина отказа',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }


    /**
     * column type_tech ENUM value labels
     * @return string[]
     */
    public static function optsTypeTech()
    {
        return [
            self::TYPE_TECH_TRAKTOR => 'Трактор',
            self::TYPE_TECH_POGRUZCIK => 'Погрузчик',
            self::TYPE_TECH_SAMOSVAL => 'Самосвал',
        ];
    }

    /**
     * column payment ENUM value labels
     * @return string[]
     */
    public static function optsPayment()
    {
        return [
            self::PAYMENT_NALICNYMI_RUBLAMI => 'Наличными рублями',
            self::PAYMENT_CIFROVYMI_RUBLAMI => 'Цифровыми рублями',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_NOVAA => 'Новая',
            self::STATUS_PRINATO => 'Принято',
            self::STATUS_OTKAZANO => 'Отказано',
            self::STATUS_VYPOLNENO => 'Выполнено',
        ];
    }

    /**
     * @return string
     */
    public function displayTypeTech()
    {
        return self::optsTypeTech()[$this->type_tech];
    }

    /**
     * @return bool
     */
    public function isTypeTechTraktor()
    {
        return $this->type_tech === self::TYPE_TECH_TRAKTOR;
    }

    public function setTypeTechToTraktor()
    {
        $this->type_tech = self::TYPE_TECH_TRAKTOR;
    }

    /**
     * @return bool
     */
    public function isTypeTechPogruzcik()
    {
        return $this->type_tech === self::TYPE_TECH_POGRUZCIK;
    }

    public function setTypeTechToPogruzcik()
    {
        $this->type_tech = self::TYPE_TECH_POGRUZCIK;
    }

    /**
     * @return bool
     */
    public function isTypeTechSamosval()
    {
        return $this->type_tech === self::TYPE_TECH_SAMOSVAL;
    }

    public function setTypeTechToSamosval()
    {
        $this->type_tech = self::TYPE_TECH_SAMOSVAL;
    }

    /**
     * @return string
     */
    public function displayPayment()
    {
        return self::optsPayment()[$this->payment];
    }

    /**
     * @return bool
     */
    public function isPaymentNalicnymiRublami()
    {
        return $this->payment === self::PAYMENT_NALICNYMI_RUBLAMI;
    }

    public function setPaymentToNalicnymiRublami()
    {
        $this->payment = self::PAYMENT_NALICNYMI_RUBLAMI;
    }

    /**
     * @return bool
     */
    public function isPaymentCifrovymiRublami()
    {
        return $this->payment === self::PAYMENT_CIFROVYMI_RUBLAMI;
    }

    public function setPaymentToCifrovymiRublami()
    {
        $this->payment = self::PAYMENT_CIFROVYMI_RUBLAMI;
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusNovaa()
    {
        return $this->status === self::STATUS_NOVAA;
    }

    public function setStatusToNovaa()
    {
        $this->status = self::STATUS_NOVAA;
    }

    /**
     * @return bool
     */
    public function isStatusPrinato()
    {
        return $this->status === self::STATUS_PRINATO;
    }

    public function setStatusToPrinato()
    {
        $this->status = self::STATUS_PRINATO;
    }

    /**
     * @return bool
     */
    public function isStatusOtkazano()
    {
        return $this->status === self::STATUS_OTKAZANO;
    }

    public function setStatusToOtkazano()
    {
        $this->status = self::STATUS_OTKAZANO;
    }

    /**
     * @return bool
     */
    public function isStatusVypolneno()
    {
        return $this->status === self::STATUS_VYPOLNENO;
    }

    public function setStatusToVypolneno()
    {
        $this->status = self::STATUS_VYPOLNENO;
    }
}
