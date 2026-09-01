<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $products */
/** @var array $categories */
/** @var int|null $selectedCategory */
/** @var array $specFilters */
/** @var array $selectedFilters */
/** @var \yii\data\Pagination $pagination */

$this->title = 'Каталог газового оборудования | Сивил-Маркет';
$this->registerMetaTag(['name' => 'description', 'content' => 'Каталог газового оборудования: газовые котлы, водонагреватели, радиаторы, дымоходы, сигнализаторы газа, запорная арматура, счетчики газа. Высокое качество, сертифицированные товары.']);

// Получаем корзину пользователя один раз для всех товаров
$cartItems = [];
if (!Yii::$app->user->isGuest) {
    $cart = \app\models\Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
    if ($cart) {
        $cartItems = \yii\helpers\ArrayHelper::map($cart->cartItems, 'product_id', function($item) {
            return [
                'id' => $item->id,
                'quantity' => $item->quantity
            ];
        });
    }
}

// CSRF токен для AJAX
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="titles">
    <h1>Каталог товаров</h1>
</div>


<div class="container">
   
</div>
    <div class="catalog-container">
        <!-- Кнопка для открытия фильтров на мобильных -->
        <button class="filter-toggle-btn" id="filter-toggle">
            <span class="filter-toggle-text">Фильтры</span>
        </button>
        
        <!-- Блок фильтров - обновленная версия с фиксированной секцией категорий -->
<div class="filters-sidebar" id="filters-sidebar">
    <div class="filters-header">
        <h2>Фильтры</h2>
        <button class="reset-filters-btn" id="reset-filters-btn">Сбросить все</button>
    </div>
    
    <!-- Секция категорий (всегда развернута, без возможности сворачивания) -->
    <div class="filter-section categories-section">
        <div class="filter-section-content">
            <div class="filter-group">
                <div class="filter-options">
                    <div class="filter-option">
                        <a href="<?= Url::to(['/site/catalog']) ?>" 
                           style="color: <?= !$selectedCategory ? '#36A8E3' : 'white' ?>; text-decoration: none; display: block; padding: 5px 0;">
                            Все товары
                        </a>
                    </div>
                    <?php foreach ($categories as $category): ?>
                    <div class="filter-option">
                        <a href="<?= Url::to(['/site/catalog', 'category_id' => $category->id]) ?>" 
                           style="color: <?= $selectedCategory == $category->id ? '#36A8E3' : 'white' ?>; text-decoration: none; display: block; padding: 5px 0;">
                            <?= Html::encode($category->name) ?>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Остальные фильтры (сворачиваемые) -->
    <?php foreach ($specFilters as $specName => $values): ?>
    <div class="filter-section collapsible-section collapsed">
        <div class="filter-section-header" data-section="<?= Html::encode($specName) ?>">
            <h3><?= Html::encode($specName) ?></h3>
            <span class="filter-toggle-icon">▼</span>
        </div>
        <div class="filter-section-content" data-spec="<?= Html::encode($specName) ?>">
            <div class="filter-group">
                <div class="filter-options">
                    <?php foreach ($values as $value): ?>
                    <div class="filter-option">
                        <input type="checkbox" 
                               class="spec-filter"
                               data-spec="<?= Html::encode($specName) ?>"
                               value="<?= Html::encode($value) ?>"
                               <?= in_array($value, $selectedFilters[$specName] ?? []) ? 'checked' : '' ?>>
                        <label><?= Html::encode($value) ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    
    <button class="apply-filters" id="apply-filters-btn">Применить фильтры</button>
</div>
        <!-- Карточки товаров -->
        <div class="products-grid">
        <!-- Поиск по каталогу с иконкой -->
            <div class="catalog-search-wrapper" style="position: relative; grid-column: 1 / -1; margin-bottom: 20px;">
                <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #ffffff; font-size: 16px;"></i>
                <input type="text" 
                       id="catalog-search-input" 
                       class="catalog-search-input" 
                       placeholder="Поиск по каталогу (название, характеристики...)"
                       autocomplete="off"
                       style="width: 100%; padding: 12px 40px 12px 45px; border: 1px solid #36A8E3; border-radius: 20px; background: #001530; color: white;">
                <button id="catalog-search-clear" class="catalog-search-clear" style="display: none; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #ffffff; cursor: pointer; font-size: 18px;">✕</button>
            </div>
            <?php if (!empty($products)): ?>
                <p class="col-vo">Найдено товаров: <?= $pagination->totalCount ?> шт.</p>
                
                <?php foreach ($products as $product): 
                    $cartItem = $cartItems[$product->id] ?? null;
                ?>
                <div class="product-card1">
                    <a href="<?= Url::to(['/site/product', 'id' => $product->id]) ?>" style="text-decoration: none; color: inherit;">
                        <div class="product-image" style="background-image: url('<?= $product->image_url ?: Yii::getAlias('@web/img/item.png') ?>')">
                        </div>
                        <div class="product-info">
                            <h2 class="product-title"><?= Html::encode($product->name) ?></h2>
                            
                            <?php if ($product->productSpecs): ?>
                            <div class="product-specs">
                                <?php foreach (array_slice($product->productSpecs, 0, 4) as $spec): ?>
                                <div class="spec-item">
                                    <div class="spec-name"><?= Html::encode($spec->spec_name) ?>:</div>
                                    <div class="spec-value"><?= Html::encode($spec->spec_value) ?></div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            
                            <div class="price-section">
                                <div>
                                    <div class="current-price"><?= number_format($product->price, 0, '.', ' ') ?> руб.</div>
                                </div>
                                
                                <!-- Контейнер для управления корзиной -->
                                <div class="cart-controls" 
                                     data-product-id="<?= $product->id ?>" 
                                     data-price="<?= $product->price ?>">

                                    <?php if ($cartItem): ?>
                                        <!-- Если товар уже в корзине - показываем контролы и кнопку "В корзину" -->
                                        <div class="cart-buttons-wrapper" style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">
                                            <div class="quantity-controls" style="display: flex; gap: 5px; align-items: center;">
                                                <button class="quantity-btn decrease" data-item-id="<?= $cartItem['id'] ?>">-</button>
                                                <span class="quantity-value" data-item-id="<?= $cartItem['id'] ?>"><?= $cartItem['quantity'] ?></span>
                                                <button class="quantity-btn increase" data-item-id="<?= $cartItem['id'] ?>">+</button>
                                            </div>
                                            <a href="<?= Url::to(['/cart/index']) ?>" class="cart-link-btn">Перейти в корзину</a>
                                        </div>
                                    <?php else: ?>
                                        <!-- Кнопка "В корзину" -->
                                        <button class="buy-button add-to-cart" data-product-id="<?= $product->id ?>">В корзину</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <!-- В product-card1 после цены добавьте -->
                                <div class="stock-info" style="margin-top: 10px;">
                                    <?php if ($product->stock_quantity <= 0): ?>
                                        <i class="fa-solid fa-xmark" style="color: #ff6b6b; font-size: 14px;"></i>
                                        <span style="color: #ff6b6b; font-size: 14px;"> Нет в наличии</span>
                                    <?php elseif ($product->stock_quantity < 5): ?>
                                        <i class="fa-solid fa-triangle-exclamation" style="color: #ffa500; font-size: 14px;"></i>
                                        <span style="color: #ffa500; font-size: 14px;">Осталось: <?= $product->stock_quantity ?> шт.</span>
                                    <?php else: ?>
                                        <i class="fa-solid fa-check" style="color: #4caf50; font-size: 14px;"></i>
                                        <span style="color: #4caf50; font-size: 14px;">В наличии</span>
                                    <?php endif; ?>
                                </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
                
                <!-- Пагинация -->
                <div class="pagination" style="grid-column: 1 / -1; margin-top: 30px;">
                    <?php if ($pagination->pageCount > 1): ?>
                        <?php if ($pagination->page > 0): ?>
                            <a href="<?= Url::to(['/site/catalog', 'page' => $pagination->page - 1] + Yii::$app->request->get()) ?>" class="pagination-button prev-next">Назад</a>
                        <?php else: ?>
                            <span class="pagination-button prev-next disabled">Назад</span>
                        <?php endif; ?>
                        
                        <?php for ($page = 0; $page < $pagination->pageCount; $page++): ?>
                            <?php if ($page == $pagination->page): ?>
                                <span class="pagination-button active"><?= $page + 1 ?></span>
                            <?php else: ?>
                                <a href="<?= Url::to(['/site/catalog', 'page' => $page] + Yii::$app->request->get()) ?>" class="pagination-button"><?= $page + 1 ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($pagination->page < $pagination->pageCount - 1): ?>
                            <a href="<?= Url::to(['/site/catalog', 'page' => $pagination->page + 1] + Yii::$app->request->get()) ?>" class="pagination-button prev-next">Вперед</a>
                        <?php else: ?>
                            <span class="pagination-button prev-next disabled">Вперед</span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                
            <?php else: ?>
                <p class="col-vo" style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    В этой категории пока нет товаров
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Модальное окно для авторизации -->
<div id="authModal" class="auth-modal" style="display: none;">
    <div class="auth-modal-content">
        <div class="auth-modal-header">
            <h3>Требуется авторизация</h3>
            <button class="auth-modal-exit">x</button>
        </div>
        <div class="auth-modal-body">
            <p>Для добавления товаров в корзину необходимо авторизоваться.</p>
            <p>Перейти на страницу входа?</p>
        </div>
        <div class="auth-modal-footer">
            <button class="auth-modal-cancel">Отмена</button>
            <button class="auth-modal-confirm">Войти</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfParam = '<?= $csrfParam ?>';
    const csrfToken = '<?= $csrfToken ?>';
    const isGuest = <?= Yii::$app->user->isGuest ? 'true' : 'false' ?>;
    
    let pendingCallback = null;
    const modal = document.getElementById('authModal');
    const cancelBtn = document.querySelector('.auth-modal-cancel');
    const confirmBtn = document.querySelector('.auth-modal-confirm');
    const exitBtn = document.querySelector('.auth-modal-exit');
    
    function closeModal() {
        if (modal) modal.style.display = 'none';
        pendingCallback = null;
    }
    
    function showModal(callback) {
        if (!modal) return;
        pendingCallback = callback;
        modal.style.display = 'flex';
    }
    
    if (cancelBtn) cancelBtn.onclick = closeModal;
    if (exitBtn) exitBtn.onclick = closeModal;
    if (confirmBtn) {
        confirmBtn.onclick = function() {
            closeModal();
            if (pendingCallback) {
                pendingCallback();
            } else {
                window.location.href = '<?= Url::to(['/site/login']) ?>';
            }
        };
    }
    
    window.onclick = function(event) {
        if (event.target === modal) closeModal();
    };
    
    function checkAuth(callback) {
        if (isGuest) {
            showModal(callback);
            return false;
        }
        if (callback) callback();
        return true;
    }
    
    function updateCartCounter(count) {
        const cartIcon = document.querySelector('.cart-icon-container');
        if (cartIcon) {
            let badge = cartIcon.querySelector('.cart-badge');
            if (count > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'cart-badge';
                    cartIcon.appendChild(badge);
                }
                badge.textContent = count;
            } else if (badge) {
                badge.remove();
            }
        }
    }
    
    function handleResponse(data) {
        if (data.redirect) {
            window.location.href = data.redirect;
            return false;
        }
        return true;
    }
    
    document.addEventListener('click', function(e) {
        const target = e.target;
        
        // Обновленный обработчик добавления в корзину
if (target.classList.contains('add-to-cart')) {
    e.preventDefault();
    const productId = target.dataset.productId;
    const controls = target.closest('.cart-controls');

    checkAuth(function() {
        fetch('<?= Url::to(['/cart/ajax-add']) ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: csrfParam + '=' + csrfToken + '&product_id=' + productId + '&quantity=1'
        })
        .then(response => response.json())
        .then(data => {
            if (!handleResponse(data)) return;
            if (data.success) {
                updateCartCounter(data.count);
                // Добавляем контролы количества и кнопку "Перейти в корзину"
                controls.innerHTML = `
                    <div class="cart-buttons-wrapper" style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px">
                        <div class="quantity-controls" style="display: flex; gap: 5px; align-items: center;">
                            <button class="quantity-btn decrease" data-item-id="${data.itemId}">-</button>
                            <span class="quantity-value" data-item-id="${data.itemId}">1</span>
                            <button class="quantity-btn increase" data-item-id="${data.itemId}">+</button>
                        </div>
                        <a href="<?= Url::to(['/cart/index']) ?>" class="cart-link-btn">Перейти в корзину</a>
                    </div>
                `;
            } else if (data.error) {
                showErrorModal(data.error);
            }
        })
        .catch(error => console.error('Ошибка:', error));
    });
}
        
        // Увеличение количества
        if (target.classList.contains('increase')) {
            e.preventDefault();
            const itemId = target.dataset.itemId;
            const quantitySpan = document.querySelector('.quantity-value[data-item-id="' + itemId + '"]');
            const newQuantity = parseInt(quantitySpan.textContent) + 1;
            
            checkAuth(function() {
                fetch('<?= Url::to(['/cart/ajax-update']) ?>', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: csrfParam + '=' + csrfToken + '&item_id=' + itemId + '&quantity=' + newQuantity
                })
                .then(response => response.json())
                .then(data => {
                    if (!handleResponse(data)) return;
                    if (data.success) {
                        quantitySpan.textContent = newQuantity;
                        updateCartCounter(data.count);
                    }
                })
                .catch(error => console.error('Ошибка:', error));
            });
        }
        
        // Уменьшение количества
        if (target.classList.contains('decrease')) {
            e.preventDefault();
            const itemId = target.dataset.itemId;
            const quantitySpan = document.querySelector('.quantity-value[data-item-id="' + itemId + '"]');
            const currentQuantity = parseInt(quantitySpan.textContent);
            const newQuantity = currentQuantity - 1;
            
            checkAuth(function() {
                if (newQuantity === 0) {
                    // Удаляем товар
                    fetch('<?= Url::to(['/cart/ajax-remove']) ?>', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: csrfParam + '=' + csrfToken + '&item_id=' + itemId
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!handleResponse(data)) return;
                        if (data.success) {
                            updateCartCounter(data.count);
                            const controls = target.closest('.cart-controls');
                            const productId = controls.dataset.productId;
                            // Возвращаем только кнопку "В корзину"
                            controls.innerHTML = `<button class="buy-button add-to-cart" data-product-id="${productId}">В корзину</button>`;
                        }
                    })
                    .catch(error => console.error('Ошибка:', error));
                } else {
                    // Обновляем количество
                    fetch('<?= Url::to(['/cart/ajax-update']) ?>', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: csrfParam + '=' + csrfToken + '&item_id=' + itemId + '&quantity=' + newQuantity
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!handleResponse(data)) return;
                        if (data.success) {
                            quantitySpan.textContent = newQuantity;
                            updateCartCounter(data.count);
                        }
                    })
                    .catch(error => console.error('Ошибка:', error));
                }
            });
        }
    });
});

// Скрипт для управления фильтрами на мобильных
<?php
$this->registerJs("
    // ==================== ФИЛЬТРЫ ====================
    const filterSidebar = document.getElementById('filters-sidebar');
    const filterToggle = document.getElementById('filter-toggle');
    const applyFiltersBtn = document.getElementById('apply-filters-btn');
    const resetFiltersBtn = document.getElementById('reset-filters-btn');
    const body = document.body;

    let overlay = document.querySelector('.filter-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'filter-overlay';
        body.appendChild(overlay);
    }

    function openFilters() {
        filterSidebar.classList.add('active');
        overlay.classList.add('active');
        body.style.overflow = 'hidden';
    }

    function closeFilters() {
        filterSidebar.classList.remove('active');
        overlay.classList.remove('active');
        body.style.overflow = '';
    }

    if (filterToggle) filterToggle.onclick = openFilters;
    if (overlay) overlay.onclick = closeFilters;

    // Сворачивание секций
    const headers = document.querySelectorAll('.filter-section-header');
    headers.forEach(header => {
        header.onclick = function(e) {
            e.stopPropagation();
            const section = this.closest('.filter-section');
            if (section) {
                section.classList.toggle('collapsed');
                const icon = this.querySelector('.filter-toggle-icon');
                if (icon) {
                    icon.textContent = section.classList.contains('collapsed') ? '▼' : '▲';
                }
            }
        };
    });

    // Получить выбранные фильтры
    function getSelectedFilters() {
        const filters = {};
        const checkboxes = document.querySelectorAll('.spec-filter:checked');
        
        checkboxes.forEach(checkbox => {
            const specName = checkbox.getAttribute('data-spec');
            const value = checkbox.value;
            
            if (!filters[specName]) {
                filters[specName] = [];
            }
            if (!filters[specName].includes(value)) {
                filters[specName].push(value);
            }
        });
        
        return filters;
    }

    // ПРИМЕНИТЬ ФИЛЬТРЫ
    if (applyFiltersBtn) {
        applyFiltersBtn.onclick = function() {
            const selectedFilters = getSelectedFilters();
            const currentCategoryId = " . json_encode($selectedCategory) . ";
            
            let params = [];
            
            if (currentCategoryId) {
                params.push('category_id=' + currentCategoryId);
            }
            
            for (const [specName, values] of Object.entries(selectedFilters)) {
                for (const value of values) {
                    params.push('filters[' + encodeURIComponent(specName) + '][]=' + encodeURIComponent(value));
                }
            }
            
            let newUrl = window.location.pathname;
            if (params.length > 0) {
                newUrl = window.location.pathname + '?' + params.join('&');
            }
            
            window.location.href = newUrl;
        };
    }

    // СБРОСИТЬ ФИЛЬТРЫ
    if (resetFiltersBtn) {
        resetFiltersBtn.onclick = function() {
            const currentCategoryId = " . json_encode($selectedCategory) . ";
            let newUrl = window.location.pathname;
            if (currentCategoryId) {
                newUrl = window.location.pathname + '?category_id=' + currentCategoryId;
            }
            window.location.href = newUrl;
        };
    }
");
?>

// ==================== ПОИСК ПО КАТАЛОГУ ====================
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('catalog-search-input');
    const searchClear = document.getElementById('catalog-search-clear');
    const productsGrid = document.querySelector('.products-grid');
    
    if (!searchInput) return;
    
    let searchTimeout;
    
    function searchProducts() {
        const query = searchInput.value.trim();
        
        if (query.length < 2) {
            // Если меньше 2 символов - перезагружаем страницу
            if (query === '') {
                window.location.reload();
            }
            return;
        }
        
        // Показываем индикатор загрузки
        showLoading();
        
        fetch('<?= Url::to(['/site/search-products']) ?>?q=' + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateProductsGrid(data);
                }
                hideLoading();
            })
            .catch(error => {
                console.error('Ошибка:', error);
                hideLoading();
            });
    }
    
    function showLoading() {
        let loader = document.querySelector('.search-loader');
        if (!loader) {
            loader = document.createElement('div');
            loader.className = 'search-loader';
            loader.style.cssText = 'grid-column: 1 / -1; text-align: center; padding: 50px; color: #36A8E3;';
            loader.innerHTML = '<i class="fas fa-spinner fa-spin fa-2x"></i><p>Поиск...</p>';
            productsGrid.appendChild(loader);
        }
        loader.style.display = 'block';
    }
    
    function hideLoading() {
        const loader = document.querySelector('.search-loader');
        if (loader) loader.style.display = 'none';
    }
    
    function updateProductsGrid(data) {
        // Скрываем все товары
        const allProducts = productsGrid.querySelectorAll('.product-card1');
        allProducts.forEach(product => {
            product.style.display = 'none';
        });
        
        const countElement = productsGrid.querySelector('.col-vo');
        const pagination = productsGrid.querySelector('.pagination');
        
        if (data.products.length > 0) {
            // Обновляем счетчик
            if (countElement) {
                countElement.style.display = 'block';
                countElement.textContent = `Найдено товаров: ${data.totalCount} шт.`;
            }
            
            // Показываем найденные товары
            data.products.forEach((product, index) => {
                if (allProducts[index]) {
                    // Обновляем существующую карточку
                    updateProductCard(allProducts[index], product);
                    allProducts[index].style.display = '';
                }
            });
            
            // Скрываем пагинацию при поиске
            if (pagination) pagination.style.display = 'none';
            
        } else {
            // Ничего не найдено
            if (countElement) countElement.style.display = 'none';
            if (pagination) pagination.style.display = 'none';
            showNoResults(data.query);
        }
    }
    
    function updateProductCard(card, product) {
        const link = card.querySelector('a');
        if (link) link.href = product.url;
        
        const image = card.querySelector('.product-image');
        if (image) image.style.backgroundImage = `url('${product.image_url}')`;
        
        const title = card.querySelector('.product-title');
        if (title) title.textContent = product.name;
        
        const price = card.querySelector('.current-price');
        if (price) price.textContent = new Intl.NumberFormat('ru-RU').format(product.price) + ' руб.';
        
        // Обновляем характеристики
        const specsContainer = card.querySelector('.product-specs');
        if (specsContainer && product.specs) {
            specsContainer.innerHTML = '';
            product.specs.slice(0, 4).forEach(spec => {
                const specItem = document.createElement('div');
                specItem.className = 'spec-item';
                specItem.innerHTML = `
                    <div class="spec-name">${escapeHtml(spec.spec_name)}:</div>
                    <div class="spec-value">${escapeHtml(spec.spec_value)}</div>
                `;
                specsContainer.appendChild(specItem);
            });
        }
        
        // Обновляем наличие
        const stockInfo = card.querySelector('.stock-info');
        if (stockInfo) {
            if (product.stock_quantity <= 0) {
                stockInfo.innerHTML = '<i class="fa-solid fa-xmark" style="color: #ff6b6b;"></i><span style="color: #ff6b6b;"> Нет в наличии</span>';
            } else if (product.stock_quantity < 5) {
                stockInfo.innerHTML = `<i class="fa-solid fa-triangle-exclamation" style="color: #ffa500;"></i><span style="color: #ffa500;"> Осталось: ${product.stock_quantity} шт.</span>`;
            } else {
                stockInfo.innerHTML = '<i class="fa-solid fa-check" style="color: #4caf50;"></i><span style="color: #4caf50;"> В наличии</span>';
            }
        }
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Задержка при вводе
    searchInput.addEventListener('input', function() {
        if (searchTimeout) clearTimeout(searchTimeout);
        
        // Показываем/скрываем кнопку очистки
        if (searchClear) {
            searchClear.style.display = this.value.trim() ? 'block' : 'none';
        }
        
        searchTimeout = setTimeout(searchProducts, 500);
    });
    
    // Очистка поиска
    if (searchClear) {
        searchClear.addEventListener('click', function() {
            searchInput.value = '';
            searchClear.style.display = 'none';
            window.location.reload();
        });
    }
});
</script>