
<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Categories;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\CategoriesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Управление категориями';
?>
<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<div style="margin-bottom: 20px; text-align: right;">
    <a href="<?= Url::to(['create']) ?>" class="admin-btn">+ Новая категория</a>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>URL (slug)</th>
            <th>Родительская категория</th>
            <th>Сортировка</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dataProvider->getModels() as $model): ?>
        <tr>
            <td><?= $model->id ?></td>
            <td><?= Html::encode($model->name) ?></td>
            <td><?= Html::encode($model->slug) ?></td>
            <td>
                <?php  
                if ($model->parent_id) {
                    $parent = Categories::findOne($model->parent_id);
                    echo $parent ? Html::encode($parent->name) : '-';
                } else {
                    echo '-';
                }
                ?>
            </td>
            <td><?= $model->sort_order ?: 0 ?></td>
            <td class="action-buttons">
                <a href="<?= Url::to(['view', 'id' => $model->id]) ?>" class="admin-btn-small" title="Просмотр">Просмотр</a>
                <a href="<?= Url::to(['update', 'id' => $model->id]) ?>" class="admin-btn-small update" title="Редактировать">Редактировать</a>
                <a href="<?= Url::to(['delete', 'id' => $model->id]) ?>" class="admin-btn-small delete" title="Удалить" 
                   onclick="return confirm('Вы уверены, что хотите удалить эту категорию?')">Удалить</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($dataProvider->totalCount == 0): ?>
    <div style="text-align: center; color: white; padding: 50px; background: #020243; border-radius: 10px; border: 1px solid #36A8E3;">
        Категорий пока нет. <a href="<?= Url::to(['create']) ?>" style="color: #36A8E3;">Создать первую?</a>
    </div>
<?php endif; ?>