<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "product_status".
 *
 * @property int $id
 * @property string $code
 * @property string|null $description
 * @property int|null $sort_order
 *
 * @property Product[] $products
 */
class ProductStatus extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description'], 'default', 'value' => null],
            [['sort_order'], 'default', 'value' => 0],
            [['code'], 'required'],
            [['sort_order'], 'integer'],
            [['code'], 'string', 'max' => 50],
            [['description'], 'string', 'max' => 255],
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
            'description' => 'Описание',
            'sort_order' => 'Порядок сортировки',
        ];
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

    public function getName()
{
    $names = [
        'active' => 'Активен',
        'inactive' => 'Неактивен',
        'hit' => 'Хит продаж',
        'new' => 'Новинка',
    ];
    return $names[$this->code] ?? $this->code;
}

}
