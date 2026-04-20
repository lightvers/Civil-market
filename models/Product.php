<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string|null $description
 * @property float $price
 * @property float|null $old_price
 * @property int|null $stock_quantity
 * @property string|null $article
 * @property string|null $image_url
 * @property int|null $status_id
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Cart[] $carts
 * @property Category $category
 * @property OrderItem[] $orderItems
 * @property ProductSpec[] $productSpecs
 * @property ProductStatus $status
 */
class Product extends \yii\db\ActiveRecord
{
    public $imageFile;
    
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'old_price', 'article', 'image_url', 'status_id'], 'default', 'value' => null],
            [['stock_quantity'], 'default', 'value' => 0],
            [['category_id', 'name', 'price'], 'required'],
            [['category_id', 'stock_quantity', 'status_id'], 'integer'],
            [['description'], 'string'],
            [['price', 'old_price'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'image_url'], 'string', 'max' => 255],
            [['article'], 'string', 'max' => 50],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductStatus::class, 'targetAttribute' => ['status_id' => 'id']],
            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg, webp, gif', 'maxSize' => 5 * 1024 * 1024, 'skipOnEmpty' => true, 'checkExtensionByMimeType' => false],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category_id' => 'Категория',
            'name' => 'Название',
            'description' => 'Описание',
            'price' => 'Цена',
            'old_price' => 'Старая цена',
            'stock_quantity' => 'Количество на складе',
            'article' => 'Артикул',
            'image_url' => 'Изображение',
            'status_id' => 'Статус',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
            'imageFile' => 'Загрузить изображение',
        ];
    }

    /**
     * Проверка доступного количества товара
     * @param int $requestedQuantity Запрашиваемое количество
     * @return bool
     */
    public function isAvailable($requestedQuantity = 1)
    {
        return $this->stock_quantity >= $requestedQuantity && $this->stock_quantity > 0;
    }

    /**
     * Получение доступного количества для заказа
     * @return int
     */
    public function getAvailableQuantity()
    {
        return max(0, $this->stock_quantity);
    }

    /**
     * Списание товара со склада
     * @param int $quantity
     * @return bool
     */
    public function decreaseStock($quantity)
    {
        if ($this->stock_quantity >= $quantity) {
            $this->stock_quantity -= $quantity;
            return $this->save(false);
        }
        return false;
    }

    /**
     * Возврат товара на склад (при отмене заказа)
     * @param int $quantity
     * @return bool
     */
    public function increaseStock($quantity)
    {
        $this->stock_quantity += $quantity;
        return $this->save(false);
    }

    /**
     * Upload image file
     * @return bool
     */
    public function upload()
    {
        if (!$this->imageFile instanceof UploadedFile) {
            return false;
        }

        // Проверяем, существует ли временный файл
        if (!file_exists($this->imageFile->tempName)) {
            Yii::error('Временный файл не существует: ' . $this->imageFile->tempName);
            return false;
        }

        try {
            $uploadPath = Yii::getAlias('@webroot/uploads/products/');
            
            // Создаем директорию, если не существует
            if (!is_dir($uploadPath)) {
                if (!mkdir($uploadPath, 0777, true) && !is_dir($uploadPath)) {
                    Yii::error('Не удалось создать директорию: ' . $uploadPath);
                    return false;
                }
            }
            
            // Проверяем права на запись
            if (!is_writable($uploadPath)) {
                chmod($uploadPath, 0777);
                if (!is_writable($uploadPath)) {
                    Yii::error('Нет прав на запись в директорию: ' . $uploadPath);
                    return false;
                }
            }
            
            // Генерируем уникальное имя файла
            $fileName = md5(uniqid() . $this->imageFile->baseName) . '.' . $this->imageFile->extension;
            $filePath = $uploadPath . $fileName;
            
            // Сохраняем файл
            if ($this->imageFile->saveAs($filePath)) {
                // Удаляем старое изображение, если оно есть и это не новое создание
                if (!$this->isNewRecord && $this->image_url) {
                    $this->deleteOldImage();
                }
                
                // Сохраняем путь к изображению в базе данных
                $this->image_url = '/uploads/products/' . $fileName;
                return true;
            } else {
                Yii::error('Не удалось сохранить файл: ' . $filePath);
            }
        } catch (\Exception $e) {
            Yii::error('Ошибка при загрузке файла: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Delete old image file
     * @return bool
     */
    private function deleteOldImage()
    {
        if ($this->image_url) {
            $oldFilePath = Yii::getAlias('@webroot') . $this->image_url;
            if (file_exists($oldFilePath) && is_file($oldFilePath)) {
                return unlink($oldFilePath);
            }
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
        
        // Удаляем файл изображения при удалении записи
        $this->deleteOldImage();
        
        return true;
    }

    /**
     * Gets query for [[Carts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarts()
    {
        return $this->hasMany(Cart::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[OrderItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductSpecs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductSpecs()
    {
        return $this->hasMany(ProductSpec::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(ProductStatus::class, ['id' => 'status_id']);
    }
}