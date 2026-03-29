<?php

namespace app\controllers\admin;

use Yii;
use app\models\Category;
use app\models\search\CategorySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\VerbFilter;

/**
 * CategoryController implements the CRUD actions for Category model.
 */
class CategoryController extends Controller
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
     * Lists all Category models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new CategorySearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Category model.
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
     * Creates a new Category model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Category();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // Загрузка картинки
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                if ($model->imageFile) {
                    $this->uploadImage($model);
                }
                
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Категория успешно создана');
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
     * Updates an existing Category model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            
            // Загрузка новой картинки
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->imageFile) {
                // Удаляем старую картинку
                $this->deleteImageFile($model->img);
                // Загружаем новую
                $this->uploadImage($model);
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Категория успешно обновлена');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Category model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Удаляем файл картинки
        $this->deleteImageFile($model->img);
        
        $model->delete();
        Yii::$app->session->setFlash('success', 'Категория успешно удалена');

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
        
        // Удаляем файл картинки
        if ($this->deleteImageFile($model->img)) {
            $model->img = null;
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
     * @param Category $model
     * @return bool
     */
    private function uploadImage($model)
    {
        if (!$model->imageFile) {
            return false;
        }
        
        // Создаем папку если её нет
        $uploadPath = Yii::getAlias('@webroot/uploads/categories');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        $fileName = 'category_' . time() . '_' . uniqid() . '.' . $model->imageFile->extension;
        $filePath = $uploadPath . '/' . $fileName;
        
        if ($model->imageFile->saveAs($filePath)) {
            // СЖИМАЕМ И УМЕНЬШАЕМ
            $this->compressAndResizeImage($filePath, $model->imageFile->extension, 800, 80);
            
            $model->img = '/uploads/categories/' . $fileName;
            return true;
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
                imagepng($newImage, $filePath, 6);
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
     * Delete image file method
     * @param string $imagePath
     * @return bool
     */
    private function deleteImageFile($imagePath)
    {
        // Не удаляем заглушку
        if ($imagePath && $imagePath !== '/images/no-image.jpg') {
            $file = Yii::getAlias('@webroot' . $imagePath);
            if (file_exists($file) && is_file($file)) {
                return unlink($file);
            }
        }
        return false;
    }

    /**
     * Finds the Category model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Category the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Category::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрашиваемая страница не существует.');
    }
}