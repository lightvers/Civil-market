<?php

namespace app\controllers\admin;

use app\models\Product;
use app\models\search\ProductSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use Yii;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                        'delete-image' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Product models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Product model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Product();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                
                if ($model->save()) {
                    // Загружаем и сжимаем изображение после сохранения модели
                    if ($model->imageFile) {
                        $this->uploadImage($model);
                        // Сохраняем еще раз, чтобы обновить image_url
                        $model->save(false);
                    }
                    Yii::$app->session->setFlash('success', 'Товар успешно создан.');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Product model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldImage = $model->image_url;

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            
            // Если загружено новое изображение
            if ($model->imageFile) {
                // Удаляем старое изображение
                $this->deleteImageFile($oldImage);
                // Загружаем и сжимаем новое
                $this->uploadImage($model);
            } else {
                // Если новое изображение не загружено, оставляем старое
                $model->image_url = $oldImage;
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Товар успешно обновлен.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Product model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Удаляем файл изображения
        $this->deleteImageFile($model->image_url);
        
        $model->delete();
        Yii::$app->session->setFlash('success', 'Товар успешно удален.');

        return $this->redirect(['index']);
    }

    /**
     * Deletes image only
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDeleteImage($id)
    {
        $model = $this->findModel($id);
        
        // Удаляем файл изображения
        if ($this->deleteImageFile($model->image_url)) {
            $model->image_url = null;
            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Изображение успешно удалено');
            } else {
                Yii::$app->session->setFlash('error', 'Не удалось обновить запись');
            }
        } else {
            Yii::$app->session->setFlash('error', 'Не удалось удалить файл изображения');
        }

        return $this->redirect(['update', 'id' => $model->id]);
    }

    /**
     * Upload image method with compression and resize
     * @param Product $model
     * @return bool
     */
    private function uploadImage($model)
    {
        if (!$model->imageFile) {
            return false;
        }
        
        // Создаем папку если её нет
        $uploadPath = Yii::getAlias('@webroot/uploads/products');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        $fileName = 'product_' . time() . '_' . uniqid() . '.' . $model->imageFile->extension;
        $filePath = $uploadPath . '/' . $fileName;
        
        // Сохраняем файл
        if ($model->imageFile->saveAs($filePath)) {
            // СЖИМАЕМ И УМЕНЬШАЕМ
            $this->compressAndResizeImage($filePath, $model->imageFile->extension, 1200, 85);
            
            $model->image_url = '/uploads/products/' . $fileName;
            return true;
        }
        
        return false;
    }

    /**
     * Delete image file method
     * @param string $imagePath
     * @return bool
     */
    private function deleteImageFile($imagePath)
    {
        if ($imagePath) {
            $file = Yii::getAlias('@webroot' . $imagePath);
            if (file_exists($file) && is_file($file)) {
                return unlink($file);
            }
        }
        return false;
    }

    /**
     * Compress and resize image
     * @param string $filePath
     * @param string $extension
     * @param int $maxWidth
     * @param int $quality
     */
    private function compressAndResizeImage($filePath, $extension, $maxWidth, $quality)
    {
        list($width, $height) = getimagesize($filePath);
        
        // Уменьшаем если ширина больше максимальной
        if ($width > $maxWidth) {
            $newHeight = floor($height * ($maxWidth / $width));
            
            if (in_array(strtolower($extension), ['jpg', 'jpeg'])) {
                $image = imagecreatefromjpeg($filePath);
                $newImage = imagecreatetruecolor($maxWidth, $newHeight);
                imagecopyresampled($newImage, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
                imagejpeg($newImage, $filePath, $quality);
                imagedestroy($image);
                imagedestroy($newImage);
            } elseif (strtolower($extension) == 'png') {
                $image = imagecreatefrompng($filePath);
                $newImage = imagecreatetruecolor($maxWidth, $newHeight);
                
                // Сохраняем прозрачность
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                
                imagecopyresampled($newImage, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
                imagepng($newImage, $filePath, 6); // 6 = уровень сжатия PNG
                imagedestroy($image);
                imagedestroy($newImage);
            }
        } else {
            // Просто сжимаем без изменения размера
            if (in_array(strtolower($extension), ['jpg', 'jpeg'])) {
                $image = imagecreatefromjpeg($filePath);
                imagejpeg($image, $filePath, $quality);
                imagedestroy($image);
            } elseif (strtolower($extension) == 'png') {
                $image = imagecreatefrompng($filePath);
                imagepng($image, $filePath, 6);
                imagedestroy($image);
            }
        }
    }

    /**
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Product::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
    // В CatalogController.php добавьте метод для поиска по товарам

public function actionSearch()
{
    $query = Yii::$app->request->get('q', '');
    
    if (strlen($query) < 3) {
        return $this->goHome();
    }
    
    $searchTerm = '%' . $query . '%';
    
    $products = Product::find()
        ->where(['like', 'name', $searchTerm])
        ->andWhere(['status_id' => 1])
        ->all();
    
    return $this->render('search', [
        'query' => $query,
        'products' => $products,
    ]);
}
}