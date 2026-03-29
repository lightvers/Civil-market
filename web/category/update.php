
<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Categories */

$this->title = 'Редактирование: $model->name';
?>
<div class="titles">
    <h2><?= Html::encode($this->title) ?></h2>
</div>

<?= $this->render('_form', [
    'model' => $model,
]) ?>