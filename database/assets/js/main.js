
document.addEventListener('DOMContentLoaded', function() {
    initStarRating();// Звездный рейтинг
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(searchAirports, 300));
    }
    initScrollAnimations(); // Анимации при скролле
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', validateForm);
    });
});

// Звездный рейтинг
function initStarRating() {
    const starContainers = document.querySelectorAll('.star-rating');
    starContainers.forEach(container => {
        const inputs = container.querySelectorAll('input[type="radio"]');
        const ratingValue = document.getElementById('ratingValue');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                const allInputs = Array.from(inputs);
                const index = allInputs.indexOf(this);
                const actualValue = 5 - index;
                if (ratingValue) {
                    ratingValue.textContent = `${actualValue} из 5`;
                }
                console.log('Выбрана звезда:', actualValue, 'Индекс:', index);
            });
        });
        const checkedInput = container.querySelector('input:checked');
        if (checkedInput && ratingValue) {
            const allInputs = Array.from(inputs);
            const index = allInputs.indexOf(checkedInput);
            const actualValue = 5 - index;
            ratingValue.textContent = `${actualValue} из 5`;
        }
    });
}

// Поиск с задержкой
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Поиск аэропортов
async function searchAirports(e) {
    const query = e.target.value.trim();
    if (query.length < 2) return;
    try {
        const response = await fetch(`api.php?action=search&q=${encodeURIComponent(query)}`);
        const airports = await response.json();
        displaySearchResults(airports);
    } catch (error) {
        console.error('Ошибка поиска:', error);
    }
}

// Отображение результатов поиска
function displaySearchResults(airports) {
    const resultsContainer = document.getElementById('searchResults');
    if (!resultsContainer) return;
    
    if (airports.length === 0) {
        resultsContainer.innerHTML = '<div class="no-results">Аэропорты не найдены</div>';
        return;
    }
    
    resultsContainer.innerHTML = airports.map(airport => `
        <div class="airport-card fade-in">
            <div class="airport-header">
                <div class="airport-code">${airport.iata_code || 'N/A'}</div>
                <h3 class="airport-name">${airport.name}</h3>
                <div class="airport-location">${airport.municipality}, ${airport.region_name}</div>
            </div>
            <div class="airport-info">
                <div class="info-row">
                    <span class="info-label">Код ИАТА:</span>
                    <span class="info-value">${airport.iata_code || 'Не указан'}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Город:</span>
                    <span class="info-value">${airport.municipality || 'Не указан'}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Регион:</span>
                    <span class="info-value">${airport.region_name || 'Не указан'}</span>
                </div>
                <a href="airport.php?id=${airport.id}" class="btn btn-full">📊 Смотреть обстановку</a>
            </div>
        </div>
    `).join('');
}

// Валидация формы
function validateForm(e) {
    const form = e.target;
    const required = form.querySelectorAll('[required]');
    let valid = true;
    
    required.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#f44336';
            valid = false;
            let error = input.nextElementSibling;
            if (!error || !error.classList.contains('error-message')) {
                error = document.createElement('div');
                error.className = 'error-message';
                error.style.color = '#f44336';
                error.style.fontSize = '0.9em';
                error.style.marginTop = '5px';
                input.parentNode.insertBefore(error, input.nextSibling);
            }
            error.textContent = 'Это поле обязательно для заполнения';
        } else {
            input.style.borderColor = '';
            const error = input.nextElementSibling;
            if (error && error.classList.contains('error-message')) {
                error.remove();
            }
        }
    });
    
    if (!valid) {
        e.preventDefault();
        showNotification('Пожалуйста, заполните все обязательные поля', 'error');
    }
}

// Показать уведомление
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} fade-in`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(notification);
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Анимации при скролле
function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, {
        threshold: 0.1
    });
    document.querySelectorAll('.airport-card, .review-card').forEach(el => {
        observer.observe(el);
    });
}

// Форматирование времени
function formatTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Обновление времени ожидания в реальном времени
function updateWaitTimes() {
    const waitElements = document.querySelectorAll('.wait-time[data-update]');
    
    waitElements.forEach(element => {
        const lastUpdate = new Date(element.getAttribute('data-update'));
        const now = new Date();
        const diffHours = Math.floor((now - lastUpdate) / (1000 * 60 * 60));
        
        if (diffHours > 4) {
            element.classList.add('old-data');
            element.title = 'Данные могут быть устаревшими';
        }
    });
}

// Запуск обновлений
setInterval(updateWaitTimes, 60000); // Каждую минуту
updateWaitTimes(); // Первоначальный вызов