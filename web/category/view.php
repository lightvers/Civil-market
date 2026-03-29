
<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Categories;

/* @var $this yii\web\View */
/* @var $model app\models\Categories */

$this->title = 'Категория: $model->name';
?>
<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div class="admin-form" style="max-width: 800px;">
    <table style="width: 100%; color: white;">
        <tr>
            <td style="padding: 15px; background: #2C284D; width: 200px;"><strong>ID:</strong></td>
            <td style="padding: 15px;"><?= $model->id ?></td>
        </tr>
        <tr>
            <td style="padding: 15px; background: #2C284D;"><strong>Название:</strong></td>
            <td style="padding: 15px;"><?= Html::encode($model->name) ?></td>
        </tr>
        <tr>
            <td style="padding: 15px; background: #2C284D;"><strong>URL (slug):</strong></td>
            <td style="padding: 15px;"><?= Html::encode($model->slug) ?></td>
        </tr>
        <tr>
            <td style="padding: 15px; background: #2C284D;"><strong>Описание:</strong></td>
            <td style="padding: 15px;"><?= nl2br(Html::encode($model->description)) ?: '—' ?></td>
        </tr>
        <tr>
            <td style="padding: 15px; background: #2C284D;"><strong>Родительская категория:</strong></td>
            <td style="padding: 15px;">
                <?php  
                if ($model->parent_id) {
                    $parent = Categories::findOne($model->parent_id);
                    echo $parent ? Html::encode($parent->name) : '—';
                } else {
                    echo '—';
                }
                ?>
            </td>
        </tr>
        <tr>
            <td style="padding: 15px; background: #2C284D;"><strong>Изображение:</strong></td>
            <td style="padding: 15px;">
                <?php if ($model->image_url): ?>
                    <img src="<?= Url::to('@web/' . $model->image_url) ?>" style="max-width: 200px; border-radius: 5px;">
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td style="padding: 15px; background: #2C284D;"><strong>Сортировка:</strong></td>
            <td style="padding: 15px;"><?= $model->sort_order ?: 0 ?></td>
        </tr>
    </table>
    
    <div style="margin-top: 30px; text-align: center;">
        <a href="<?= Url::to(['update', 'id' => $model->id]) ?>" class="admin-btn">Редактировать</a>
        <a href="<?= Url::to(['delete', 'id' => $model->id]) ?>" class="admin-btn delete" 
           onclick="return confirm('Вы уверены, что хотите удалить эту категорию?')">Удалить</a>
        <a href="<?= Url::to(['index']) ?>" class="admin-btn">← Назад к списку</a>
    </div>
</div>