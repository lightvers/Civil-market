<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order_status".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property int|null $sort_order
 *
 * @property Order[] $orders
 * @property Product[] $products
 */
class OrderStatus extends \yii\db\ActiveRecord
{
    // Константы статусов заказа
    const STATUS_NEW = 1;           // Новый
    const STATUS_PROCESSING = 2;    // В обработке
    const STATUS_COMPLETED = 3;     // Завершен
    const STATUS_CANCELLED = 4;     // Отменен

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sort_order'], 'default', 'value' => 0],
            [['code', 'name'], 'required'],
            [['sort_order'], 'integer'],
            [['code'], 'string', 'max' => 50],
            [['name'], 'string', 'max' => 100],
            [['code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Код',
            'name' => 'Название',
            'sort_order' => 'Порядок сортировки',
        ];
    }

    /**
     * Gets query for [[Orders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::class, ['status_id' => 'id']);
    }

    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::class, ['status_id' => 'id']);
    }

    /**
     * Получить все статусы в виде массива для выпадающего списка
     * @return array
     */
    public static function getList()
    {
        return self::find()
            ->select(['name', 'id'])
            ->orderBy(['sort_order' => SORT_ASC])
            ->indexBy('id')
            ->column();
    }
}