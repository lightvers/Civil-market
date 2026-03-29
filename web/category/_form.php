
<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Categories;
?>

<div class="categories-form" style="margin-bottom: 50px;">
    <div class="admin-form" style="background: #020243; border: 1px solid #36A8E3; border-radius: 10px; padding: 30px; max-width: 800px; margin: 20px auto;">
        <?php $form = ActiveForm::begin(); ?>

        <div class="form-group" style="margin-bottom: 20px;">
            <?= $form->field($model, 'name')->textInput([
                'maxlength' => true,
                'placeholder' => 'Например: Газовые котлы',
                'style' => 'width: 100%; padding: 10px 15px; background: #08101A; border: 1px solid #36A8E3; border-radius: 6px; color: white;'
            ]) ?>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <?= $form->field($model, 'slug')->textInput([
                'maxlength' => true,
                'placeholder' => 'gazovye-kotly (оставьте пустым для автозаполнения)',
                'style' => 'width: 100%; padding: 10px 15px; background: #08101A; border: 1px solid #36A8E3; border-radius: 6px; color: white;'
            ]) ?>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <?= $form->field($model, 'description')->textarea([
                'rows' => 4,
                'placeholder' => 'Описание категории...',
                'style' => 'width: 100%; padding: 10px 15px; background: #08101A; border: 1px solid #36A8E3; border-radius: 6px; color: white;'
            ]) ?>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <?= $form->field($model, 'parent_id')->dropDownList(
                ArrayHelper::map(Categories::find()->all(), 'id', 'name'),
                [
                    'prompt' => '— Нет родительской категории —',
                    'style' => 'width: 100%; padding: 10px 15px; background: #08101A; border: 1px solid #36A8E3; border-radius: 6px; color: white;'
                ]
            ) ?>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <?= $form->field($model, 'image_url')->textInput([
                'maxlength' => true,
                'placeholder' => '/img/categories/...',
                'style' => 'width: 100%; padding: 10px 15px; background: #08101A; border: 1px solid #36A8E3; border-radius: 6px; color: white;'
            ]) ?>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <?= $form->field($model, 'sort_order')->textInput([
                'type' => 'number',
                'placeholder' => '0',
                'style' => 'width: 100%; padding: 10px 15px; background: #08101A; border: 1px solid #36A8E3; border-radius: 6px; color: white;'
            ]) ?>
        </div>

        <div class="form-group text-right" style="text-align: right; margin-top: 30px;">
            <?= Html::submitButton('<i class="bi bi-save"></i> Сохранить', [
                'class' => 'admin-btn',
                'style' => 'background: #36A8E3; color: white; border: none; padding: 10px 25px; border-radius: 6px; cursor: pointer; margin-right: 10px;'
            ]) ?>
            <?= Html::a('<i class="bi bi-x-circle"></i> Отмена', ['index'], [
                'class' => 'admin-btn delete',
                'style' => 'background: #C34339; color: white; padding: 10px 25px; border-radius: 6px; text-decoration: none; display: inline-block;'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>