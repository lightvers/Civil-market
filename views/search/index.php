<?php
// views/search/index.php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Результаты поиска: ' . Html::encode($query);
?>

<div class="titles">
    <h2>Результаты поиска: "<?= Html::encode($query) ?>"</h2>
</div>

<div class="container search-results">
    <?php if (empty($categories) && empty($products)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Ничего не найдено по вашему запросу.
        </div>
    <?php else: ?>
        
        <?php if (!empty($categories)): ?>
            <div class="search-section">
                <h3>Найденные категории</h3>
                <div class="categories-list">
                    <?php foreach ($categories as $category): ?>
                        <div class="category-card">
                            <a href="<?= Url::to(['site/catalog', 'category_id' => $category->id]) ?>">
                                <?php if ($category->img): ?>
                                    <img src="<?= $category->img ?>" alt="<?= Html::encode($category->name) ?>">
                                <?php else: ?>
                                    <i class="fas fa-folder fa-3x"></i>
                                <?php endif; ?>
                                <h4><?= Html::encode($category->name) ?></h4>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($products)): ?>
            <div class="search-section">
                <h3>Найденные товары</h3>
                <div class="products-list">
                    <?php foreach ($products as $product): ?>
                        <div class="product-item">
                            <div class="product-image">
                                <a href="<?= Url::to(['site/product', 'id' => $product->id]) ?>">
                                    <?php if ($product->image_url): ?>
                                        <img src="<?= $product->image_url ?>" alt="<?= Html::encode($product->name) ?>">
                                    <?php else: ?>
                                        <img src="/img/item.png" alt="Нет изображения">
                                    <?php endif; ?>
                                </a>
                            </div>
                            <div class="product-info">
                                <h4>
                                    <a href="<?= Url::to(['site/product', 'id' => $product->id]) ?>">
                                        <?= Html::encode($product->name) ?>
                                    </a>
                                </h4>
                                <div class="product-price">
                                    <?= number_format($product->price, 0, ',', ' ') ?> ₽
                                </div>
                                <?php if ($product->old_price): ?>
                                    <div class="product-old-price">
                                        Старая цена: <?= number_format($product->old_price, 0, ',', ' ') ?> ₽
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
    <?php endif; ?>
</div>

<style>
.search-results {
    padding: 20px 0 40px;
    min-height: 500px;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.alert-info {
    background: #e3f2fd;
    border: 1px solid #90caf9;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    color: #0c5460;
    margin: 20px 0;
}

.alert-info i {
    margin-right: 10px;
}

.search-section {
    margin-bottom: 40px;
}

.search-section h3 {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #36A8E3;
    color: #ffffff;
}

.categories-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
}

.category-card {
    text-align: center;
    padding: 20px;
    background: #001530;
    border-radius: 8px;
    border: 1px solid #36A8E3;
    transition: transform 0.3s, box-shadow 0.3s;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.category-card a {
    text-decoration: none;
    color: #333;
    display: block;
}

.category-card img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    margin-bottom: 10px;
    border-radius: 8px;
}

.category-card i {
    color: #36A8E3;
    margin-bottom: 10px;
}

.category-card h4 {
    margin: 10px 0 5px;
    font-size: 16px;
}

.products-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.product-item {
    display: flex;
    gap: 20px;
    background: #001530;
    border: 1px solid #36A8E3;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    padding: 15px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.product-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.product-image {
    width: 150px;
    height: 150px;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 8px;
    background: #f5f5f5;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-info {
    flex: 1;
}

.product-info h4 {
    margin: 0 0 10px;
    font-size: 18px;
}

.product-info h4 a {
    color: #36A8E3;;
    text-decoration: none;
}

.product-info h4 a:hover {
    color: #36A8E3;
}

.product-price {
    font-size: 24px;
    font-weight: bold;
    color: #C3433A;
    margin-bottom: 5px;
}

.product-old-price {
    font-size: 14px;
    color: #999;
    text-decoration: line-through;
    margin-bottom: 10px;
}

.add-to-cart-btn {
    padding: 8px 20px;
    background: #36A8E3;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s;
    font-size: 14px;
}

.add-to-cart-btn:hover {
    background: #2c8cbf;
}

@media (max-width: 768px) {
    .product-item {
        flex-direction: column;
    }
    
    .product-image {
        width: 100%;
        height: 200px;
    }
    
    .categories-list {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Делаем карточку товара кликабельной (переход по всей карточке)
    document.querySelectorAll('.product-item').forEach(card => {
        const link = card.querySelector('h4 a');
        if (link) {
            card.style.cursor = 'pointer';
            card.addEventListener('click', function(e) {
                // Не переходим, если клик был по кнопке "В корзину"
                if (e.target.closest('.add-to-cart-btn')) {
                    return;
                }
                window.location.href = link.href;
            });
        }
    });
});

// Стили для уведомления (оставляем для обратной связи)
const notificationStyle = document.createElement('style');
notificationStyle.textContent = `
    .notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #36A8E3;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    
    .notification i {
        margin-right: 8px;
    }
    
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(notificationStyle);
</script>