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
        <input type="text" 
               id="catalog-search-input" 
               class="catalog-search-input" 
               placeholder="🔍︎  Поиск по каталогу (название, характеристики...)"
               autocomplete="off">
        <button id="catalog-search-clear" class="catalog-search-clear" style="display: none;">
            <i class="fas fa-times"></i>
        </button>
         <div id="catalog-search-suggestions" class="catalog-search-suggestions"></div>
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
        
        // Добавление в корзину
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
                        // Добавляем контролы количества и кнопку "Перейти в корзину" с единым стилем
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
    const filterSidebar = document.getElementById('filters-sidebar');
    const filterToggle = document.getElementById('filter-toggle');
    const filterClose = document.getElementById('filter-close');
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
    if (filterClose) filterClose.onclick = closeFilters;
    overlay.onclick = closeFilters;
");
?>

// ==================== ПОИСК ПО КАТАЛОГУ ====================
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('catalog-search-input');
    const searchClear = document.getElementById('catalog-search-clear');
    const suggestionsContainer = document.getElementById('catalog-search-suggestions');
    const productsGrid = document.querySelector('.products-grid');
    const originalProducts = Array.from(document.querySelectorAll('.product-card1'));
    
    let searchTimeout = null;
    let currentRequest = null;
    
    // Сохраняем оригинальные данные товаров для поиска
    const productsData = originalProducts.map(card => {
        const titleElement = card.querySelector('.product-title');
        const specsElements = card.querySelectorAll('.spec-item');
        const specs = Array.from(specsElements).map(spec => {
            const name = spec.querySelector('.spec-name')?.textContent || '';
            const value = spec.querySelector('.spec-value')?.textContent || '';
            return `${name} ${value}`;
        }).join(' ');
        
        return {
            element: card,
            title: titleElement?.textContent?.toLowerCase() || '',
            specs: specs.toLowerCase(),
            fullText: (titleElement?.textContent || '') + ' ' + specs
        };
    });
    
    // Функция фильтрации товаров
    function filterProducts(searchTerm) {
        const term = searchTerm.toLowerCase().trim();
        let visibleCount = 0;
        
        if (!term) {
            // Если поиск пустой - показываем все товары
            productsData.forEach(data => {
                data.element.classList.remove('hidden');
            });
            visibleCount = productsData.length;
            updateSearchCount(visibleCount, productsData.length);
            return;
        }
        
        // Фильтруем товары
        productsData.forEach(data => {
            const matches = data.title.includes(term) || data.specs.includes(term);
            if (matches) {
                data.element.classList.remove('hidden');
                visibleCount++;
            } else {
                data.element.classList.add('hidden');
            }
        });
        
        updateSearchCount(visibleCount, productsData.length);
        
        // Показываем сообщение если ничего не найдено
        showNoResultsMessage(visibleCount === 0 && productsData.length > 0, term);
    }
    
    // Обновление счетчика найденных товаров
    function updateSearchCount(visible, total) {
        let countElement = document.querySelector('.search-results-count');
        
        if (visible === total && !searchInput.value.trim()) {
            if (countElement) countElement.remove();
            return;
        }
        
        if (!countElement) {
            countElement = document.createElement('div');
            countElement.className = 'search-results-count';
            if (productsGrid && productsGrid.firstChild) {
                productsGrid.insertBefore(countElement, productsGrid.firstChild);
            }
        }
        
        countElement.innerHTML = `Найдено товаров: <span>${visible}</span> из ${total}`;
    }
    
    // Показ сообщения "ничего не найдено"
    function showNoResultsMessage(show, searchTerm) {
        let noResultsDiv = document.querySelector('.no-results-message');
        
        if (show && searchTerm) {
            if (!noResultsDiv) {
                noResultsDiv = document.createElement('div');
                noResultsDiv.className = 'no-results-message';
                noResultsDiv.innerHTML = `
                    <i class="fas fa-search"></i>
                    <p>По запросу "<strong>${escapeHtml(searchTerm)}</strong>" ничего не найдено</p>
                    <button onclick="document.getElementById('catalog-search-input').value=''; document.getElementById('catalog-search-input').dispatchEvent(new Event('input'));">
                        Очистить поиск
                    </button>
                `;
                if (productsGrid) productsGrid.appendChild(noResultsDiv);
            } else {
                noResultsDiv.style.display = 'block';
                const strongElement = noResultsDiv.querySelector('strong');
                if (strongElement) strongElement.textContent = escapeHtml(searchTerm);
            }
        } else if (noResultsDiv) {
            noResultsDiv.style.display = 'none';
        }
    }
    
    // Эскейп HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Автоподсказки (для поиска по каталогу)
    function fetchSuggestions(query) {
        if (query.length < 2) {
            suggestionsContainer.classList.remove('active');
            suggestionsContainer.innerHTML = '';
            return;
        }
        
        if (currentRequest) {
            currentRequest.abort();
        }
        
        suggestionsContainer.innerHTML = '<div class="catalog-suggestion-item" style="justify-content: center;">Загрузка...</div>';
        suggestionsContainer.classList.add('active');
        
        const controller = new AbortController();
        currentRequest = controller;
        
        fetch('/search/autocomplete?q=' + encodeURIComponent(query), {
            signal: controller.signal
        })
        .then(response => response.json())
        .then(data => {
            if (data.results && data.results.length > 0) {
                let html = '';
                data.results.forEach(item => {
                    if (item.type === 'product') {
                        html += `
                            <div class="catalog-suggestion-item" data-type="product" data-value="${escapeHtml(item.title)}">
                                <div class="suggestion-icon">
                                    <i class="fas ${item.icon || 'fa-box'}"></i>
                                </div>
                                <div class="suggestion-content">
                                    <div class="suggestion-title">${escapeHtml(item.title)}</div>
                                    <div class="suggestion-category">Товар</div>
                                </div>
                                ${item.price ? `<div class="suggestion-price">${Number(item.price).toLocaleString()} ₽</div>` : ''}
                            </div>
                        `;
                    } else if (item.type === 'category') {
                        html += `
                            <div class="catalog-suggestion-item" data-type="category" data-category-id="${item.id}" data-value="${escapeHtml(item.title)}">
                                <div class="suggestion-icon">
                                    <i class="fas ${item.icon || 'fa-folder'}"></i>
                                </div>
                                <div class="suggestion-content">
                                    <div class="suggestion-title">${escapeHtml(item.title)}</div>
                                    <div class="suggestion-category">Перейти в категорию</div>
                                </div>
                            </div>
                        `;
                    }
                });
                suggestionsContainer.innerHTML = html;
                
                // Добавляем обработчики кликов
                document.querySelectorAll('.catalog-suggestion-item').forEach(item => {
                    item.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const value = this.dataset.value;
                        const type = this.dataset.type;
                        
                        if (type === 'category') {
                            // Переход в категорию
                            const categoryId = this.dataset.categoryId;
                            window.location.href = `/site/catalog?category_id=${categoryId}`;
                        } else if (value) {
                            // Заполняем поиск и фильтруем
                            searchInput.value = value;
                            filterProducts(value);
                            suggestionsContainer.classList.remove('active');
                            // Подсвечиваем найденное
                            highlightSearchTerm(value);
                        }
                    });
                });
            } else {
                suggestionsContainer.innerHTML = '<div class="catalog-suggestion-item" style="justify-content: center;">Ничего не найдено</div>';
            }
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Ошибка автоподсказок:', err);
                suggestionsContainer.innerHTML = '<div class="catalog-suggestion-item" style="justify-content: center;">Ошибка загрузки</div>';
            }
        })
        .finally(() => {
            currentRequest = null;
        });
    }
    
    // Подсветка найденного текста
    function highlightSearchTerm(term) {
        if (!term) return;
        
        const termLower = term.toLowerCase();
        productsData.forEach(data => {
            if (data.element.classList.contains('hidden')) return;
            
            const titleElement = data.element.querySelector('.product-title');
            if (titleElement && data.title.includes(termLower)) {
                const originalText = titleElement.textContent;
                const regex = new RegExp(`(${escapeRegex(term)})`, 'gi');
                titleElement.innerHTML = originalText.replace(regex, '<span style="background: #ffc107; color: #001530; padding: 0 2px; border-radius: 3px;">$1</span>');
            }
        });
    }
    
    function escapeRegex(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }
    
    // Восстановление оригинальных названий
    function restoreTitles() {
        productsData.forEach(data => {
            const titleElement = data.element.querySelector('.product-title');
            if (titleElement && data.element.classList.contains('hidden') === false) {
                titleElement.innerHTML = data.element.querySelector('.product-title')?.innerHTML || data.title;
            }
        });
    }
    
    // Обработчик ввода
    searchInput.addEventListener('input', function(e) {
        const query = this.value;
        
        // Показываем/скрываем кнопку очистки
        if (searchClear) {
            searchClear.style.display = query ? 'block' : 'none';
        }
        
        // Фильтруем товары
        filterProducts(query);
        
        // Восстанавливаем названия
        restoreTitles();
        
        // Подсвечиваем если есть поиск
        if (query.trim()) {
            highlightSearchTerm(query.trim());
        }
        
        // Автоподсказки
        clearTimeout(searchTimeout);
        if (query.length >= 2) {
            searchTimeout = setTimeout(() => fetchSuggestions(query), 300);
        } else {
            suggestionsContainer.classList.remove('active');
        }
    });
    
    // Очистка поиска
    if (searchClear) {
        searchClear.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.focus();
            filterProducts('');
            restoreTitles();
            suggestionsContainer.classList.remove('active');
            searchClear.style.display = 'none';
        });
    }
    
    // Закрыть подсказки при клике вне
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
            suggestionsContainer.classList.remove('active');
        }
    });
    
    // Поиск по Enter
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            suggestionsContainer.classList.remove('active');
            filterProducts(this.value);
            restoreTitles();
            if (this.value.trim()) {
                highlightSearchTerm(this.value.trim());
            }
        }
    });
    
    // Сохраняем оригинальные названия для восстановления
    window.restoreOriginalTitles = restoreTitles;
});

</script>