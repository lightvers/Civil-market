<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "product_spec".
 *
 * @property int $id
 * @property int $product_id
 * @property string $spec_name
 * @property string $spec_value
 * @property int|null $sort_order
 *
 * @property Product $product
 */
class ProductSpec extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_spec';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sort_order'], 'default', 'value' => 0],
            [['product_id', 'spec_name', 'spec_value'], 'required'],
            [['product_id', 'sort_order'], 'integer'],
            [['spec_name'], 'string', 'max' => 100],
            [['spec_value'], 'string', 'max' => 255],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'ID Продукта',
            'spec_name' => 'Название характеристики',
            'spec_value' => 'Значение характеристики',
            'sort_order' => 'Порядок сортировки',
        ];
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

}
