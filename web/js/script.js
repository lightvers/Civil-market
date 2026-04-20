document.addEventListener("DOMContentLoaded", function () {
    let e = document.querySelector(".search-icon"),
        t = document.querySelector(".search-field"),
        n = document.querySelector(".search-close"),
        s = document.querySelector(".header");
    e &&
        t &&
        n &&
        (e.addEventListener("click", function (n) {
            n.stopPropagation(),
                t.classList.toggle("active"),
                s && s.classList.contains("fixed") && (t.style.top = s.offsetHeight + "px"),
                t.classList.contains("active")
                    ? ((e.style.display = "none"),
                      setTimeout(() => {
                          t.querySelector("input").focus();
                      }, 100))
                    : (e.style.display = "block");
        }),
        n.addEventListener("click", function () {
            t.classList.remove("active"), (e.style.display = "block");
        }),
        document.addEventListener("click", function (n) {
            t.contains(n.target) || e.contains(n.target) || (t.classList.remove("active"), (e.style.display = "block"));
        }),
        window.addEventListener("scroll", function () {
            t.classList.contains("active") &&
                s &&
                s.classList.contains("fixed") &&
                (t.style.top = s.offsetHeight + "px");
        }),
        window.addEventListener("resize", function () {
            t.classList.contains("active") &&
                s &&
                s.classList.contains("fixed") &&
                (t.style.top = s.offsetHeight + "px");
        }));
}),
    document.addEventListener("DOMContentLoaded", function () {
        let e = document.querySelector(".slider-container"),
            t = document.querySelectorAll(".slide"),
            n = document.querySelector(".slider-prev"),
            s = document.querySelector(".slider-next"),
            i = document.querySelectorAll(".indicator");
        if (!e || 0 === t.length) return;
        let o = 0,
            a = t.length;
        function r(t) {
            (o = t),
                (e.style.transform = `translateX(-${100 * o}%)`),
                i.forEach((e, t) => {
                    e.classList.toggle("active", t === o);
                });
        }
        function c() {
            r((o = (o + 1) % a));
        }
        let l = setInterval(c, 7e3);
        s &&
            s.addEventListener("click", function () {
                clearInterval(l), c(), (l = setInterval(c, 7e3));
            }),
            n &&
                n.addEventListener("click", function () {
                    clearInterval(l), r((o = (o - 1 + a) % a)), (l = setInterval(c, 7e3));
                }),
            i.forEach((e, t) => {
                e.addEventListener("click", function () {
                    clearInterval(l), r(t), (l = setInterval(c, 7e3));
                });
            });
        let d = document.querySelector(".slider");
        d &&
            (d.addEventListener("mouseenter", function () {
                clearInterval(l);
            }),
            d.addEventListener("mouseleave", function () {
                l = setInterval(c, 7e3);
            }));
    }),
    document.addEventListener("DOMContentLoaded", function () {
        let e = document.querySelector(".burger-menu"),
            t = document.querySelector(".nav");
        if (!e || !t) return;
        e.addEventListener("click", function (e) {
            e.stopPropagation(),
                this.classList.toggle("active"),
                t.classList.toggle("active"),
                t.classList.contains("active")
                    ? (document.body.style.overflow = "hidden")
                    : (document.body.style.overflow = "");
        });
        let n = document.querySelectorAll(".nav a");
        n.forEach((n) => {
            n.addEventListener("click", function () {
                window.innerWidth <= 992 &&
                    (e.classList.remove("active"), t.classList.remove("active"), (document.body.style.overflow = ""));
            });
        }),
            document.addEventListener("click", function (n) {
                t.contains(n.target) ||
                    e.contains(n.target) ||
                    (e.classList.remove("active"), t.classList.remove("active"), (document.body.style.overflow = ""));
            }),
            window.addEventListener("resize", function () {
                window.innerWidth > 992 &&
                    (e.classList.remove("active"), t.classList.remove("active"), (document.body.style.overflow = ""));
            });
    }),
    document.addEventListener("DOMContentLoaded", function () {
        let e = document.querySelector(".header"),
            t = document.body;
        if (!e) return;
        let n = e.offsetHeight,
            s = 0,
            i = !1;
        function o() {
            (function i() {
                let o = window.pageYOffset || document.documentElement.scrollTop;
                o > 100
                    ? (e.classList.add("fixed"),
                      t.classList.add("has-fixed-header"),
                      o > s && o > n
                          ? (e.style.transform = "translateY(-100%)")
                          : (e.style.transform = "translateY(0)"))
                    : (e.classList.remove("fixed"),
                      t.classList.remove("has-fixed-header"),
                      (e.style.transform = "translateY(0)")),
                    (s = o);
            })(),
                (i = !1);
        }
        window.addEventListener("scroll", function () {
            i || (requestAnimationFrame(o), (i = !0));
        }),
            window.addEventListener("resize", function () {
                t.style.setProperty("--header-height", e.offsetHeight + "px");
            }),
            t.style.setProperty("--header-height", n + "px");
    }),
    document.addEventListener("DOMContentLoaded", function () {
        let e = document.getElementById("apply-filters-btn");
        e &&
            e.addEventListener("click", function () {
                var e = new URL(window.location.href),
                    t = new URLSearchParams(e.search);
                t.delete("filters"), t.delete("page");
                var n = {};
                for (var s in (document.querySelectorAll(".spec-filter:checked").forEach(function (e) {
                    var t = e.dataset.spec,
                        s = e.value;
                    n[t] || (n[t] = []), n[t].push(s);
                }),
                n))
                    n[s].forEach(function (e) {
                        t.append("filters[" + s + "][]", e);
                    });
                window.location.href = e.pathname + "?" + t.toString();
            });
    }),
    document.addEventListener("DOMContentLoaded", function () {
        console.log("Карта инициализирована");
    });
// ==================== ФИЛЬТРЫ ====================
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Сворачивание секций фильтров
    function saveCollapsedSections() {
        const sections = document.querySelectorAll('.filter-section');
        const collapsedSections = [];
        sections.forEach((section, index) => {
            if (section.classList.contains('collapsed')) {
                collapsedSections.push(index);
            }
        });
        localStorage.setItem('collapsedFilters', JSON.stringify(collapsedSections));
    }
    
    function loadCollapsedSections() {
        const saved = localStorage.getItem('collapsedFilters');
        const sections = document.querySelectorAll('.filter-section');
        
        if (saved && JSON.parse(saved).length > 0) {
            const collapsedSections = JSON.parse(saved);
            sections.forEach((section, index) => {
                if (collapsedSections.includes(index)) {
                    section.classList.add('collapsed');
                } else {
                    section.classList.remove('collapsed');
                }
            });
        } else {
            // Сворачиваем ВСЕ секции, кроме категорий
            sections.forEach((section) => {
                const header = section.querySelector('.filter-section-header');
                if (header) {
                    const titleElement = header.querySelector('h2, h3');
                    const titleText = titleElement ? titleElement.textContent.trim() : '';
                    const isCategorySection = titleText === 'Категории';
                    
                    // Если это НЕ категория - сворачиваем
                    if (!isCategorySection) {
                        section.classList.add('collapsed');
                    } else {
                        section.classList.remove('collapsed');
                    }
                }
            });
            saveCollapsedSections();
        }
    }
    
    // Добавляем возможность сворачивать/разворачивать
    document.querySelectorAll('.filter-section-header').forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function(e) {
            e.stopPropagation();
            const section = this.closest('.filter-section');
            if (section) {
                section.classList.toggle('collapsed');
                saveCollapsedSections();
            }
        });
    });
    
    loadCollapsedSections();
    
    // 2. Кнопка сброса фильтров
    const resetBtn = document.getElementById('reset-filters-btn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            // Снимаем все галочки
            document.querySelectorAll('.spec-filter').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            const url = new URL(window.location.href);
            const params = new URLSearchParams(url.search);
            
            params.delete('filters');
            params.delete('page');
            
            const categoryId = params.get('category_id');
            let newUrl = url.pathname;
            if (categoryId) {
                newUrl += '?category_id=' + categoryId;
            }
            
            window.location.href = newUrl;
        });
    }
    
    // 3. Кнопка "Применить фильтры"
    const applyBtn = document.getElementById('apply-filters-btn');
    if (applyBtn) {
        applyBtn.addEventListener('click', function() {
            const url = new URL(window.location.href);
            const params = new URLSearchParams(url.search);
            
            params.delete('filters');
            params.delete('page');
            
            const filters = {};
            document.querySelectorAll('.spec-filter:checked').forEach(cb => {
                const specName = cb.dataset.spec;
                const value = cb.value;
                if (!filters[specName]) filters[specName] = [];
                filters[specName].push(value);
            });
            
            for (const [specName, values] of Object.entries(filters)) {
                values.forEach(value => {
                    params.append('filters[' + specName + '][]', value);
                });
            }
            
            window.location.href = url.pathname + '?' + params.toString();
        });
    }
    
    // 4. Счетчик активных фильтров на кнопке сброса
    function updateFiltersCount() {
        const count = document.querySelectorAll('.spec-filter:checked').length;
        const resetBtn = document.getElementById('reset-filters-btn');
        if (!resetBtn) return;
        
        let indicator = resetBtn.querySelector('.active-filters-indicator');
        if (count > 0) {
            if (!indicator) {
                indicator = document.createElement('span');
                indicator.className = 'active-filters-indicator';
                resetBtn.appendChild(indicator);
            }
            indicator.textContent = count;
        } else if (indicator) {
            indicator.remove();
        }
    }
    
    updateFiltersCount();
    
    // Обновляем счетчик при изменении чекбоксов
    const observer = new MutationObserver(updateFiltersCount);
    document.querySelectorAll('.spec-filter').forEach(checkbox => {
        observer.observe(checkbox, { attributes: true });
        // Добавляем обновление счетчика при клике
        checkbox.addEventListener('change', updateFiltersCount);
    });
    
    // 5. Мобильные фильтры
    const filterSidebar = document.getElementById('filters-sidebar');
    const filterToggle = document.getElementById('filter-toggle');
    const filterClose = document.getElementById('filter-close');
    
    let overlay = document.querySelector('.filter-overlay');
    if (!overlay && filterSidebar) {
        overlay = document.createElement('div');
        overlay.className = 'filter-overlay';
        document.body.appendChild(overlay);
    }
    
    function openFilters() {
        if (filterSidebar) {
            filterSidebar.classList.add('active');
            if (overlay) overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeFilters() {
        if (filterSidebar) {
            filterSidebar.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    }
    
    if (filterToggle) filterToggle.onclick = openFilters;
    if (filterClose) filterClose.onclick = closeFilters;
    if (overlay) overlay.onclick = closeFilters;
    
    // Закрываем при клике вне области на десктопе
    document.addEventListener('click', function(e) {
        if (window.innerWidth > 992 && filterSidebar && !filterSidebar.contains(e.target) && filterToggle && !filterToggle.contains(e.target)) {
            closeFilters();
        }
    });
    
    // Закрываем при изменении размера окна
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992 && filterSidebar && filterSidebar.classList.contains('active')) {
            closeFilters();
        }
    });
    
});

// ==================== ПОИСК С АВТОПОДСКАЗКАМИ ====================
document.addEventListener('DOMContentLoaded', function() {
    const searchIcon = document.querySelector('.search-container i');
    const searchField = document.querySelector('.search-field');
    const searchClose = document.querySelector('.search-close');
    const searchInput = document.querySelector('.search-field input');
    const header = document.querySelector('.header');
    
    let autocompleteTimeout = null;
    let currentRequest = null;
    
    // Создаем контейнер для автоподсказок
    let suggestionsContainer = document.createElement('div');
    suggestionsContainer.className = 'autocomplete-suggestions';
    searchField.appendChild(suggestionsContainer);
    
    // Открыть/закрыть поле поиска
    if (searchIcon && searchField && searchClose) {
        searchIcon.addEventListener('click', function(e) {
            e.stopPropagation();
            searchField.classList.toggle('active');
            if (searchField.classList.contains('active')) {
                searchInput.focus();
                searchIcon.style.display = 'none';
            } else {
                searchIcon.style.display = 'block';
                suggestionsContainer.classList.remove('active');
                suggestionsContainer.innerHTML = '';
            }
        });
        
        searchClose.addEventListener('click', function() {
            searchField.classList.remove('active');
            searchIcon.style.display = 'block';
            suggestionsContainer.classList.remove('active');
            suggestionsContainer.innerHTML = '';
            searchInput.value = '';
        });
        
        // Закрыть при клике вне поля
        document.addEventListener('click', function(e) {
            if (!searchField.contains(e.target) && !searchIcon.contains(e.target)) {
                searchField.classList.remove('active');
                searchIcon.style.display = 'block';
                suggestionsContainer.classList.remove('active');
            }
        });
    }
    
    // Автоподсказки при вводе
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            
            if (autocompleteTimeout) {
                clearTimeout(autocompleteTimeout);
            }
            
            if (query.length < 3) {
                suggestionsContainer.classList.remove('active');
                suggestionsContainer.innerHTML = '';
                return;
            }
            
            // Показываем индикатор загрузки
            suggestionsContainer.innerHTML = '<div class="autocomplete-loading"><i class="fas fa-spinner fa-spin"></i> Загрузка...</div>';
            suggestionsContainer.classList.add('active');
            
            // Отменяем предыдущий запрос
            if (currentRequest) {
                currentRequest.abort();
            }
            
            // Делаем запрос
            currentRequest = $.ajax({
                url: '/search/autocomplete',
                data: { q: query },
                dataType: 'json',
                success: function(data) {
                    renderSuggestions(data.results);
                },
                error: function() {
                    suggestionsContainer.innerHTML = '<div class="autocomplete-loading">Ошибка загрузки</div>';
                },
                complete: function() {
                    currentRequest = null;
                }
            });
        });
        
        // Обработка нажатия Enter
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query.length >= 3) {
                    window.location.href = '/search/index?q=' + encodeURIComponent(query);
                }
            }
        });
    }
    
    // Функция отображения подсказок
    function renderSuggestions(results) {
        if (!results || results.length === 0) {
            suggestionsContainer.innerHTML = '<div class="autocomplete-loading">Ничего не найдено</div>';
            return;
        }
        
        let html = '';
        results.forEach(item => {
            html += `
                <div class="autocomplete-item ${item.type}" data-url="${item.url}">
                    <div class="autocomplete-icon">
                        <i class="fas ${item.icon}"></i>
                    </div>
                    <div class="autocomplete-content">
                        <div class="autocomplete-title">${escapeHtml(item.title)}</div>
                        <div class="autocomplete-text">${escapeHtml(item.text)}</div>
                    </div>
                    ${item.price ? `<div class="autocomplete-price">${formatPrice(item.price)}</div>` : ''}
                </div>
            `;
        });
        
        suggestionsContainer.innerHTML = html;
        
        // Добавляем обработчики кликов
        document.querySelectorAll('.autocomplete-item').forEach(item => {
            item.addEventListener('click', function() {
                const url = this.dataset.url;
                if (url) {
                    window.location.href = url;
                }
            });
        });
    }
    
    // Вспомогательные функции
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function formatPrice(price) {
        return new Intl.NumberFormat('ru-RU').format(price) + ' ₽';
    }
    
    // Добавляем стили для автоподсказок
    const style = document.createElement('style');
    style.textContent = `
        .autocomplete-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #001530;;
            border: 1px solid #36A8E3;
            border-radius: 8px;
            max-height: 400px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: none;
            margin-top: 5px;
        }
        
        .autocomplete-suggestions.active {
            display: block;
        }
        
        .autocomplete-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: 1px solid ;
        }
        
        .autocomplete-item:hover {
            background: #36A8E3;
        }
        
        .autocomplete-item.category {
            border-left: 3px solid #36A8E3;
        }
        
        .autocomplete-item.product {
            border-left: 3px solid #ff9800;
        }
        
        .autocomplete-icon {
            width: 40px;
            text-align: center;
            margin-right: 15px;
        }
        
        .autocomplete-icon i {
            font-size: 20px;
            color: white;
        }
        
        .autocomplete-content {
            flex: 1;
        }
        
        .autocomplete-title {
            font-weight: 500;
            margin-bottom: 5px;
            color: #ffffff;
        }
        
        .autocomplete-text {
            font-size: 12px;
            color: #ffffff;
        }
        
        .autocomplete-price {
            font-weight: bold;
            color: #36A8E3;
            margin-left: 15px;
        }
        
        .autocomplete-loading {
            padding: 15px;
            text-align: center;
            color: #ffffff;
        }
        
        .fa-spinner {
            margin-right: 8px;
        }
    `;
    document.head.appendChild(style);
});
// Добавляем стили для кастомного скроллера автоподсказок
const autocompleteStyles = document.createElement('style');
autocompleteStyles.textContent = `
    /* Кастомный скроллер для автоподсказок */
    .autocomplete-suggestions {
        scrollbar-width: thin;
        scrollbar-color: #36A8E3 #001530;
    }
    
    .autocomplete-suggestions::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    
    .autocomplete-suggestions::-webkit-scrollbar-track {
        background: #001530;
        border-radius: 10px;
    }
    
    .autocomplete-suggestions::-webkit-scrollbar-thumb {
        background: #36A8E3;
        border-radius: 10px;
        transition: background 0.3s;
    }
    
    .autocomplete-suggestions::-webkit-scrollbar-thumb:hover {
        background: #ffc107;
    }
    
    /* Firefox */
    .autocomplete-suggestions {
        scrollbar-width: thin;
        scrollbar-color: #36A8E3 #001530;
    }
    
    /* Для Edge и IE */
    .autocomplete-suggestions {
        -ms-overflow-style: -ms-autohiding-scrollbar;
    }
    
    /* Плавный скролл */
    .autocomplete-suggestions {
        scroll-behavior: smooth;
    }
`;
document.head.appendChild(autocompleteStyles);

// ==================== СЛАЙДЕР С ПОДДЕРЖКОЙ СВАЙПОВ ====================
document.addEventListener("DOMContentLoaded", function () {
    let sliderContainer = document.querySelector(".slider-container");
    let slides = document.querySelectorAll(".slide");
    let prevBtn = document.querySelector(".slider-prev");
    let nextBtn = document.querySelector(".slider-next");
    let indicators = document.querySelectorAll(".indicator");
    let slider = document.querySelector(".slider");
    
    if (!sliderContainer || slides.length === 0) return;
    
    let currentIndex = 0;
    let slidesCount = slides.length;
    let autoInterval = null;
    let autoDelay = 7000; // 7 секунд
    
    // === Переменные для свайпов ===
    let touchStartX = 0;
    let touchStartY = 0;
    let touchEndX = 0;
    let touchEndY = 0;
    let isSwiping = false;
    let minSwipeDistance = 50; // Минимальное расстояние для свайпа (пикселей)
    
    // === Функция переключения слайда ===
    function goToSlide(index) {
        currentIndex = index;
        sliderContainer.style.transform = `translateX(-${100 * currentIndex}%)`;
        
        // Обновляем индикаторы
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle("active", i === currentIndex);
        });
    }
    
    // === Следующий слайд ===
    function nextSlide() {
        currentIndex = (currentIndex + 1) % slidesCount;
        goToSlide(currentIndex);
    }
    
    // === Предыдущий слайд ===
    function prevSlide() {
        currentIndex = (currentIndex - 1 + slidesCount) % slidesCount;
        goToSlide(currentIndex);
    }
    
    // === Запуск автопрокрутки ===
    function startAutoPlay() {
        if (autoInterval) clearInterval(autoInterval);
        autoInterval = setInterval(() => {
            nextSlide();
        }, autoDelay);
    }
    
    // === Остановка автопрокрутки ===
    function stopAutoPlay() {
        if (autoInterval) {
            clearInterval(autoInterval);
            autoInterval = null;
        }
    }
    
    // === Обработчики свайпов (касаний) ===
    function handleTouchStart(e) {
        // Получаем координаты касания
        touchStartX = e.changedTouches[0].screenX;
        touchStartY = e.changedTouches[0].screenY;
        isSwiping = true;
        
        // Останавливаем автопрокрутку во время взаимодействия
        stopAutoPlay();
    }
    
    function handleTouchMove(e) {
        if (!isSwiping) return;
        
        // Предотвращаем скролл страницы при горизонтальном свайпе
        const deltaX = e.changedTouches[0].screenX - touchStartX;
        const deltaY = e.changedTouches[0].screenY - touchStartY;
        
        // Если горизонтальное перемещение больше вертикального - блокируем скролл
        if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 10) {
            e.preventDefault();
        }
    }
    
    function handleTouchEnd(e) {
        if (!isSwiping) return;
        
        touchEndX = e.changedTouches[0].screenX;
        touchEndY = e.changedTouches[0].screenY;
        
        const deltaX = touchEndX - touchStartX;
        const deltaY = touchEndY - touchStartY;
        
        // Проверяем, что свайп горизонтальный и достаточно длинный
        if (Math.abs(deltaX) > minSwipeDistance && Math.abs(deltaX) > Math.abs(deltaY)) {
            if (deltaX > 0) {
                // Свайп вправо - предыдущий слайд
                prevSlide();
            } else {
                // Свайп влево - следующий слайд
                nextSlide();
            }
        }
        
        isSwiping = false;
        
        // Перезапускаем автопрокрутку
        startAutoPlay();
    }
    
    // === Обработчики мыши для десктопа (drag) ===
    let mouseStartX = 0;
    let isDragging = false;
    
    function handleMouseDown(e) {
        mouseStartX = e.clientX;
        isDragging = true;
        stopAutoPlay();
        
        // Меняем курсор при перетаскивании
        sliderContainer.style.cursor = "grabbing";
        sliderContainer.style.userSelect = "none";
        e.preventDefault();
    }
    
    function handleMouseMove(e) {
        if (!isDragging) return;
        
        const deltaX = e.clientX - mouseStartX;
        
        // Добавляем визуальный фидбек при перетаскивании
        if (Math.abs(deltaX) > 5) {
            e.preventDefault();
        }
    }
    
    function handleMouseUp(e) {
        if (!isDragging) return;
        
        const deltaX = e.clientX - mouseStartX;
        
        if (Math.abs(deltaX) > minSwipeDistance) {
            if (deltaX > 0) {
                prevSlide();
            } else {
                nextSlide();
            }
        }
        
        isDragging = false;
        sliderContainer.style.cursor = "";
        sliderContainer.style.userSelect = "";
        startAutoPlay();
    }
    
    // === Навешиваем обработчики касаний ===
    sliderContainer.addEventListener("touchstart", handleTouchStart, { passive: false });
    sliderContainer.addEventListener("touchmove", handleTouchMove, { passive: false });
    sliderContainer.addEventListener("touchend", handleTouchEnd);
    
    // === Навешиваем обработчики мыши для десктопа (опционально) ===
    sliderContainer.addEventListener("mousedown", handleMouseDown);
    window.addEventListener("mousemove", handleMouseMove);
    window.addEventListener("mouseup", handleMouseUp);
    
    // === Кнопки навигации ===
    if (nextBtn) {
        nextBtn.addEventListener("click", function () {
            stopAutoPlay();
            nextSlide();
            startAutoPlay();
        });
    }
    
    if (prevBtn) {
        prevBtn.addEventListener("click", function () {
            stopAutoPlay();
            prevSlide();
            startAutoPlay();
        });
    }
    
    // === Индикаторы ===
    indicators.forEach((indicator, index) => {
        indicator.addEventListener("click", function () {
            stopAutoPlay();
            goToSlide(index);
            startAutoPlay();
        });
    });
    
    // === Пауза автопрокрутки при наведении ===
    if (slider) {
        slider.addEventListener("mouseenter", function () {
            stopAutoPlay();
        });
        
        slider.addEventListener("mouseleave", function () {
            startAutoPlay();
        });
        
        // Для touch-устройств - пауза при касании слайда
        slider.addEventListener("touchstart", function () {
            stopAutoPlay();
        });
        
        slider.addEventListener("touchend", function () {
            startAutoPlay();
        });
    }
    
    // === Запускаем автопрокрутку ===
    startAutoPlay();
    
    // === Предотвращаем конфликт с системными жестами на iOS ===
    document.body.addEventListener("touchmove", function(e) {
        // Если свайп происходит на слайдере - разрешаем, иначе блокируем только при горизонтальном свайпе
        if (sliderContainer.contains(e.target)) {
            const deltaX = e.changedTouches[0].clientX - touchStartX;
            const deltaY = e.changedTouches[0].clientY - touchStartY;
            if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 10) {
                e.preventDefault();
            }
        }
    }, { passive: false });
});