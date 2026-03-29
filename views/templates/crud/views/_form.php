<?php

use yii\helpers\Inflector;
use yii\helpers\StringHelper;

/** @var yii\web\View $this */
/** @var yii\gii\generators\crud\Generator $generator */

$modelClass = StringHelper::basename($generator->modelClass);

echo "<?php\n";
?>

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var <?= ltrim($generator->modelClass, '\\') ?> $model */
/** @var yii\widgets\ActiveForm $form */
?>

<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= "<?= " ?>Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= "<?= " ?>Yii::getAlias('@web/js/script.js') ?>"></script>
<div class="<?= Inflector::camel2id($modelClass) ?>-form">

    <?= "<?php " ?>$form = ActiveForm::begin(); ?>

<?php foreach ($generator->getColumnNames() as $attribute) {
    if (in_array($attribute, ['id', 'created_at', 'updated_at'])) {
        continue;
    }
    echo "    <?= " . $generator->generateActiveField($attribute) . " ?>\n\n";
} ?>

    <div class="form-group">
        <?= "<?= " ?>Html::submitButton(<?= $generator->generateString('Save') ?>, ['class' => 'btn btn-success']) ?>
    </div>

    <?= "<?php " ?>ActiveForm::end(); ?>

</div>