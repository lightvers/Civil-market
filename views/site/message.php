<?php
use yii\helpers\Html;

$this->title = 'Сообщения с формы обратной связи';
?>

<div class="site-messages">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Тема</th>
                <th>Сообщение</th>
                <th>Статус</th>
                <th>Дата</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $message): ?>
            <tr>
                <td><?= $message->id ?></td>
                <td><?= Html::encode($message->name) ?></td>
                <td><?= Html::encode($message->email) ?></td>
                <td><?= Html::encode($message->subject) ?></td>
                <td><?= Html::encode(mb_substr($message->body, 0, 50)) ?>...</td>
                <td>
                    <?php
                    $statusClass = '';
                    switch($message->status) {
                        case 0: $statusClass = 'warning'; break;
                        case 1: $statusClass = 'info'; break;
                        case 2: $statusClass = 'success'; break;
                    }
                    ?>
                    <span class="badge bg-<?= $statusClass ?>">
                        <?= $message->getStatusText() ?>
                    </span>
                </td>
                <td><?= Yii::$app->formatter->asDatetime($message->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>