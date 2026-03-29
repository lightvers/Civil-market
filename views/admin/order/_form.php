<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Users;
use app\models\OrderStatus;
use app\models\Product;

/** @var yii\web\View $this */
/** @var app\models\Order $model */
/** @var yii\widgets\ActiveForm $form */

$products = Product::find()->all();
?>

<!-- Подключаем стили -->
<link rel="stylesheet" href="<?= Yii::getAlias('@web/css/style.css') ?>">
<!-- Подключаем скрипты -->
<script src="<?= Yii::getAlias('@web/js/script.js') ?>"></script>

<div style="margin-top: 40px">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'user_id')->dropDownList(
                ArrayHelper::map(Users::find()->all(), 'id', function($user) {
                    return $user->first_name . ' ' . $user->last_name . ' (' . $user->phone . ')';
                }),
                ['prompt' => '— Выберите пользователя —']
            ) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'status_id')->dropDownList(
                ArrayHelper::map(OrderStatus::find()->all(), 'id', 'name'),
                ['prompt' => '— Выберите статус —']
            ) ?>
        </div>
    </div>

    <?= $form->field($model, 'order_number')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'total_amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>

    <h3 style="color: #36A8E3; margin-top: 20px;">Товары в заказе</h3>

    <table class="table table-bordered" id="items-table">
        <thead>
            <tr>
                <th>Товар</th>
                <th>Цена</th>
                <th>Количество</th>
                <th>Сумма</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="items-body">
            <?php if (!empty($model->items)): ?>
                <?php foreach ($model->items as $index => $item): ?>
                <tr>
                    <td>
                        <select name="items[<?= $index ?>][product_id]" class="form-control product-select">
                            <option value="">— Выберите товар —</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= $product->id ?>" data-price="<?= $product->price ?>" <?= $item['product_id'] == $product->id ? 'selected' : '' ?>>
                                    <?= Html::encode($product->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="0.01" name="items[<?= $index ?>][price]" value="<?= $item['price'] ?>" class="form-control item-price" readonly>
                    </td>
                    <td>
                        <input type="number" name="items[<?= $index ?>][quantity]" value="<?= $item['quantity'] ?>" class="form-control item-quantity" min="1">
                    </td>
                    <td class="item-total"><?= $item['price'] * $item['quantity'] ?></td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-item">×</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="text-align: right;">Итого:</th>
                <th id="grand-total">0</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <button type="button" class="btn btn-success" style="margin-left: 0" id="add-item">+ Добавить товар</button>

  <div class="form-group">
    <?= Html::a('Назад', ['index'], ['class' => 'btn btn-default', 'style' => 'margin-left: 0']) ?>
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
</div>

    <?php ActiveForm::end(); ?>

</div>

<?php
// Генерируем опции для JS
$productOptions = '';
foreach ($products as $product) {
    $productOptions .= '<option value="' . $product->id . '" data-price="' . $product->price . '">' . addslashes($product->name) . '</option>';
}

$js = <<<JS
function calculateTotals() {
    var grandTotal = 0;
    $('#items-body tr').each(function() {
        var price = parseFloat($(this).find('.item-price').val()) || 0;
        var quantity = parseInt($(this).find('.item-quantity').val()) || 0;
        var total = price * quantity;
        $(this).find('.item-total').text(total.toFixed(2));
        grandTotal += total;
    });
    $('#grand-total').text(grandTotal.toFixed(2));
}

var itemIndex = $('#items-body tr').length;

$('#add-item').click(function() {
    var html = '<tr>' +
        '<td>' +
        '<select name="items[' + itemIndex + '][product_id]" class="form-control product-select">' +
        '<option value="">— Выберите товар —</option>' +
        '{$productOptions}' +
        '</select>' +
        '</td>' +
        '<td><input type="number" step="0.01" name="items[' + itemIndex + '][price]" class="form-control item-price" readonly></td>' +
        '<td><input type="number" name="items[' + itemIndex + '][quantity]" class="form-control item-quantity" value="1" min="1"></td>' +
        '<td class="item-total">0</td>' +
        '<td><button type="button" class="btn btn-danger btn-sm remove-item">×</button></td>' +
        '</tr>';
    $('#items-body').append(html);
    itemIndex++;
});

$(document).on('change', '.product-select', function() {
    var row = $(this).closest('tr');
    var price = $(this).find('option:selected').data('price');
    row.find('.item-price').val(price);
    calculateTotals();
});

$(document).on('input', '.item-quantity', function() {
    calculateTotals();
});

$(document).on('click', '.remove-item', function() {
    $(this).closest('tr').remove();
    calculateTotals();
});

calculateTotals();
JS;
$this->registerJs($js);
?>