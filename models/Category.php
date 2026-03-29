<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "category".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string $img
 * @property int|null $sort_order
 *
 * @property Product[] $products
 */
class Category extends \yii\db\ActiveRecord
{
    public $imageFile; // для загрузки файла
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category';
    }
    /**
     * {@inheritdoc}
     */
    public function rules()
{
    return [
        [['description'], 'default', 'value' => null],
        [['sort_order'], 'default', 'value' => 0],
        [['name'], 'required'],
        [['description'], 'string'],
        [['sort_order'], 'integer'],
        [['name'], 'string', 'max' => 100],
        [['img'], 'string', 'max' => 255],
        [['imageFile'], 'file', 
            'extensions' => 'png, jpg, jpeg, webp, gif', 
            'maxSize' => 5 * 1024 * 1024,
            'checkExtensionByMimeType' => false,
        ],
    ];
}
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'description' => 'Описание',
            'img' => 'Изображение',
            'imageFile' => 'Файл изображения',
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
        return $this->hasMany(Product::class, ['category_id' => 'id']);
    }
}