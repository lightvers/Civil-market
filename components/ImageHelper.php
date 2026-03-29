<?php
namespace app\components;

use yii\base\Component;
use yii\web\UploadedFile;

class ImageHelper extends Component
{
    /**
     * Сохраняет и сжимает изображение
     * @param UploadedFile $file Загруженный файл
     * @param string $folder Папка для сохранения (например 'products', 'categories')
     * @param int $maxWidth Максимальная ширина
     * @param int $quality Качество JPEG (1-100)
     * @return string|null Относительный путь к файлу или null при ошибке
     */
    public static function saveImage($file, $folder, $maxWidth = 1200, $quality = 85)
    {
        // Создаем папку если её нет
        $uploadDir = \Yii::getAlias('@webroot/uploads/' . $folder);
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Генерируем уникальное имя
        $extension = $file->extension;
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filePath = $uploadDir . '/' . $filename;
        
        // Сохраняем файл
        if ($file->saveAs($filePath)) {
            // Сжимаем в зависимости от типа
            if (in_array(strtolower($extension), ['jpg', 'jpeg'])) {
                self::compressJpeg($filePath, $quality, $maxWidth);
            } elseif (strtolower($extension) == 'png') {
                self::compressPng($filePath, $quality, $maxWidth);
            }
            
            return '/uploads/' . $folder . '/' . $filename;
        }
        
        return null;
    }
    
    /**
     * Сжатие JPEG с изменением размера
     */
    private static function compressJpeg($path, $quality, $maxWidth)
    {
        list($width, $height) = getimagesize($path);
        
        // Если ширина больше максимальной - уменьшаем
        if ($width > $maxWidth) {
            $newHeight = floor($height * ($maxWidth / $width));
            $image = imagecreatefromjpeg($path);
            $newImage = imagecreatetruecolor($maxWidth, $newHeight);
            imagecopyresampled($newImage, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
            imagejpeg($newImage, $path, $quality);
            imagedestroy($image);
            imagedestroy($newImage);
        } else {
            // Просто сжимаем
            $image = imagecreatefromjpeg($path);
            imagejpeg($image, $path, $quality);
            imagedestroy($image);
        }
    }
    
    /**
     * Сжатие PNG с изменением размера
     */
    private static function compressPng($path, $quality, $maxWidth)
    {
        list($width, $height) = getimagesize($path);
        
        // Для PNG качество от 0 до 9 (меньше = сильнее сжатие)
        $pngQuality = floor(9 - ($quality / 11.11));
        if ($pngQuality < 0) $pngQuality = 0;
        if ($pngQuality > 9) $pngQuality = 9;
        
        if ($width > $maxWidth) {
            $newHeight = floor($height * ($maxWidth / $width));
            $image = imagecreatefrompng($path);
            
            // Сохраняем прозрачность
            $newImage = imagecreatetruecolor($maxWidth, $newHeight);
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            
            imagecopyresampled($newImage, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
            imagepng($newImage, $path, $pngQuality);
            imagedestroy($image);
            imagedestroy($newImage);
        } else {
            $image = imagecreatefrompng($path);
            imagepng($image, $path, $pngQuality);
            imagedestroy($image);
        }
    }
    
    /**
     * Создает миниатюру изображения
     * @param string $imagePath Путь к оригиналу
     * @param int $width Ширина миниатюры
     * @param int $height Высота миниатюры
     * @return string|null Путь к миниатюре
     */
    public static function createThumbnail($imagePath, $width, $height)
    {
        $fullPath = \Yii::getAlias('@webroot' . $imagePath);
        if (!file_exists($fullPath)) {
            return null;
        }
        
        $info = pathinfo($fullPath);
        $thumbPath = $info['dirname'] . '/' . $info['filename'] . "_{$width}x{$height}." . $info['extension'];
        
        list($origWidth, $origHeight) = getimagesize($fullPath);
        
        // Создаем миниатюру
        $image = imagecreatefromstring(file_get_contents($fullPath));
        $thumb = imagecreatetruecolor($width, $height);
        
        // Для PNG сохраняем прозрачность
        if ($info['extension'] == 'png') {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
        }
        
        imagecopyresampled($thumb, $image, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);
        
        if ($info['extension'] == 'jpg' || $info['extension'] == 'jpeg') {
            imagejpeg($thumb, $thumbPath, 85);
        } elseif ($info['extension'] == 'png') {
            imagepng($thumb, $thumbPath, 6);
        }
        
        imagedestroy($image);
        imagedestroy($thumb);
        
        return $info['dirname'] . '/' . $info['filename'] . "_{$width}x{$height}." . $info['extension'];
    }
}