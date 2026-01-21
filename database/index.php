
<?php
require_once 'config/database.php';
include 'includes/header.php';

// Получаем ВСЕ аэропорты для карты
$all_airports = $conn->query("
    SELECT a.*, COUNT(ai.info_id) as update_count 
    FROM airports a 
    LEFT JOIN airport_info ai ON a.id = ai.airport_id 
    GROUP BY a.id
");

// Получаем популярные аэропорты
$popular_airports = $conn->query("
    SELECT a.*, COUNT(ai.info_id) as update_count 
    FROM airports a 
    LEFT JOIN airport_info ai ON a.id = ai.airport_id 
    WHERE a.iata_code IN ('SVO', 'DME', 'LED', 'VKO', 'AER')
    GROUP BY a.id 
    ORDER BY update_count DESC 
    LIMIT 6
");

// Получение последних обновлений
$recent_updates = $conn->query("
    SELECT ai.*, a.name, a.iata_code 
    FROM airport_info ai 
    JOIN airports a ON ai.airport_id = a.id 
    ORDER BY ai.updated_at DESC 
    LIMIT 5
");

$stats = $conn->query("
    SELECT 
        COUNT(DISTINCT a.id) as total_airports,
        COUNT(DISTINCT ai.airport_id) as airports_with_info,
        COUNT(ai.info_id) as total_updates
    FROM airports a
    LEFT JOIN airport_info ai ON a.id = ai.airport_id
")->fetch_assoc();

// Получаем данные для карты в PHP
$airports_for_map = $conn->query("
    SELECT id, name, iata_code, municipality, region_name, 
           latitude_deg, longitude_deg, type
    FROM airports 
    WHERE latitude_deg IS NOT NULL 
      AND longitude_deg IS NOT NULL
")->fetch_all(MYSQLI_ASSOC);
?>

<div class="header">
    <div class="header-content">
        <h1 class="logo">✈️ Аэропорты России</h1>
        <p class="tagline">Актуальная оперативная обстановка от путешественников</p>
        
        <div class="search-container">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="🔍 Найдите аэропорт по названию, например, Pulkovo...">
                <button onclick="searchAirportsManual()">Поиск</button>
            </div>
            <div id="searchResults" class="airports-grid" style="margin-top: 20px;"></div>
        </div>
    </div>
</div>

<div class="container">
    <!-- карта -->
    <div id="map-section">
        <h2 style="color: #4a148c; margin-bottom: 0;">
            <i class="fas fa-map-marked-alt"></i> Карта аэропортов России
        </h2>
        <div id="map"></div>
        <div class="map-status" style="margin-top: 0;">
            <div style="background: #f9f0ff; padding: 10px 20px; border-radius: 12px; border: 1px solid #f0e6f6; box-shadow: 0 3px 10px rgba(123, 31, 162, 0.08);
            width: 100%; border-radius: 0 0 15px 15px;">
                <!-- основная строка -->
                <div style="display: flex; justify-content: space-between; align-items: center; 
                margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f0e6f6; padding-right: 40px;">
                    <div id="mapInfo" style="color: #666; font-size: 1em; font-weight: 600;">
                        <i class="fas fa-plane" style="color: #7b1fa2; margin-right: 8px;"></i>
                        Загрузка карты...
                    </div>
                    
                    <!-- метки на карте -->
                    <div class="map-legend" style="display: flex; gap: 60px; font-size: 0.9em;">
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <div style="width: 14px; height: 14px; background: #ff4081; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.2);"></div>
                            <span style="color: #555; white-space: nowrap;">Крупный</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <div style="width: 14px; height: 14px; background: #ff9800; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.2);"></div>
                            <span style="color: #555; white-space: nowrap;">Средний</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <div style="width: 14px; height: 14px; background: #4caf50; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.2);"></div>
                            <span style="color: #555; white-space: nowrap;">Малый</span>
                        </div>
                    </div>
                </div>
                <!-- пояснение -->
                <div style="text-align: center; color: #888; font-size: 0.85em;">
                    <i class="fas fa-info-circle" style="margin-right: 5px;"></i>
                    Цвет метки показывает тип аэропорта
                </div>
            </div>
        </div>
    </div>
    
    <div class="stats-bar" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0;">
        <?php
        $stats = $conn->query("
            SELECT 
                COUNT(DISTINCT a.id) as total_airports,
                COUNT(DISTINCT ai.airport_id) as airports_with_info,
                COUNT(ai.info_id) as total_updates,
                MAX(ai.updated_at) as last_update
            FROM airports a
            LEFT JOIN airport_info ai ON a.id = ai.airport_id
        ")->fetch_assoc();
        ?>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <div style="font-size: 2.5em; color: #7b1fa2; margin-bottom: 10px;"><?php echo $stats['total_airports']; ?></div>
            <div style="color: #666;">Всего аэропортов</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <div style="font-size: 2.5em; color: #ff4081; margin-bottom: 10px;"><?php echo $stats['total_updates']; ?></div>
            <div style="color: #666;">Обновлений от пользователей</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <div style="font-size: 2.5em; color: #9c27b0; margin-bottom: 10px;"><?php echo $stats['airports_with_info']; ?></div>
            <div style="color: #666;">Аэропортов с информацией</div>
        </div>
    </div>

    <h2 style="margin: 40px 0 20px; color: #4a148c;">🏆 Самые популярные аэропорты</h2>
    <div class="airports-grid">
        <?php while($airport = $popular_airports->fetch_assoc()): ?>
        <div class="airport-card fade-in">
            <div class="airport-header">
                <div class="airport-code"><?php echo $airport['iata_code'] ?: 'N/A'; ?></div>
                <h3 class="airport-name"><?php echo htmlspecialchars($airport['name']); ?></h3>
                <div class="airport-location">
                    <?php echo htmlspecialchars($airport['municipality'] . ', ' . $airport['region_name']); ?>
                </div>
            </div>
            <div class="airport-info">
                <div class="info-row">
                    <span class="info-label">Код ИАТА:</span>
                    <span class="info-value"><?php echo $airport['iata_code'] ?: 'Не указан'; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Тип:</span>
                    <span class="info-value"><?php echo $airport['type'] ?: 'Не указан'; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Регион:</span>
                    <span class="info-value"><?php echo htmlspecialchars($airport['region_name']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Обновлений:</span>
                    <span class="info-value" style="color: #ff4081; font-weight: bold;">
                        <?php echo $airport['update_count']; ?>
                    </span>
                </div>
                <a href="airport.php?id=<?php echo $airport['id']; ?>" class="btn btn-full">
                    📊 Смотреть обстановку
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <h2 style="margin: 40px 0 20px; color: #4a148c;">🔄 Последние обновления</h2>
    <div class="recent-updates">
        <?php while($update = $recent_updates->fetch_assoc()): ?>
        <div class="update-card" style="background: white; padding: 15px; margin-bottom: 15px; border-radius: 10px; border-left: 4px solid #ff4081;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <strong><?php echo htmlspecialchars($update['name']); ?> (<?php echo $update['iata_code']; ?>)</strong>
                <small style="color: #888;"><?php echo date('d.m.Y H:i', strtotime($update['updated_at'])); ?></small>
            </div>
            <div style="margin-top: 10px; color: #555;">
                <?php 
                if($update['security_wait_time']) echo "⏱️ Досмотр: " . htmlspecialchars($update['security_wait_time']) . " | ";
                if($update['checkin_status']) echo "📋 Регистрация: " . htmlspecialchars($update['checkin_status']) . " | ";
                if($update['user_tip']) echo "💡 Совет: " . substr(htmlspecialchars($update['user_tip']), 0, 50) . "...";
                ?>
            </div>
            <div style="margin-top: 10px; text-align: right;">
                <a href="airport.php?id=<?php echo $update['airport_id']; ?>" style="color: #7b1fa2; text-decoration: none; font-size: 0.9em;">
                    Подробнее →
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div style="text-align: center; margin: 50px 0;">
        <h3 style="color: #4a148c; margin-bottom: 20px;">💡 Как это работает?</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div style="background: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <div style="font-size: 2.5em; margin-bottom: 15px;">🔍</div>
                <h4>Найдите аэропорт</h4>
                <p>Используйте поиск или выберите из списка</p>
            </div>
            <div style="background: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <div style="font-size: 2.5em; margin-bottom: 15px;">📝</div>
                <h4>Добавьте информацию</h4>
                <p>Расскажите о текущей обстановке</p>
            </div>
            <div style="background: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <div style="font-size: 2.5em; margin-bottom: 15px;">🤝</div>
                <h4>Помогите другим</h4>
                <p>Ваша информация поможет путешественникам</p>
            </div>
        </div>
    </div>
</div>

<!-- скрипт для карты -->
<script>
ymaps.ready(initMap);

function initMap() {
    console.log('Загружаем карту России...');

    const map = new ymaps.Map('map', {
        center: [61.5240, 105.3188], // центр России
        zoom: 15,
        controls: ['zoomControl', 'fullscreenControl']
    });

    map.controls.remove('searchControl');
    map.controls.remove('typeSelector');

    const status = document.getElementById('mapInfo');
    status.textContent = 'Добавляем аэропорты на карту...';

    const airports = <?= json_encode($airports_for_map) ?>;
    console.log('Аэропорты для карты:', airports.length);

    if (airports.length > 0) {
        status.textContent = `Добавлено ${airports.length} аэропортов на карту`;

        const clusterer = new ymaps.Clusterer({
            preset: 'islands#invertedVioletClusterIcons',
            clusterDisableClickZoom: true,
            clusterHideIconOnBalloonOpen: false,
            geoObjectHideIconOnBalloonOpen: false
        });
        
        // добавляем каждый аэропорт на карту
        airports.forEach(airport => {
            if (!airport.latitude_deg || !airport.longitude_deg) return;
            
            const lat = parseFloat(airport.latitude_deg);
            const lng = parseFloat(airport.longitude_deg);
            
            if (isNaN(lat) || isNaN(lng)) return;

            let color = '#4caf50';
            if (airport.type && airport.type.includes('large')) {
                color = '#ff4081';
            } else if (airport.type && airport.type.includes('medium')) {
                color = '#ff9800';
            }
            
            // создаем метку
            const placemark = new ymaps.Placemark([lat, lng], {
                balloonContentHeader: `<div style="background:#7b1fa2;color:white;padding:15px;border-radius:10px 10px 0 0;margin:-15px -15px 10px -15px">
                                        <strong style="font-size:1.2em">${airport.iata_code || 'N/A'}</strong>
                                        <div style="font-size:0.9em">${airport.name}</div>
                                      </div>`,
                balloonContentBody: `<div style="padding:10px 0">
                                        <div><strong>📍 Город:</strong> ${airport.municipality || 'Не указан'}</div>
                                        <div><strong>🏛️ Регион:</strong> ${airport.region_name || 'Не указан'}</div>
                                        <div style="text-align:center;margin-top:15px">
                                            <a href="airport.php?id=${airport.id}" style="background:#7b1fa2;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;display:inline-block">
                                                📊 Смотреть обстановку
                                            </a>
                                        </div>
                                    </div>`,
                hintContent: `${airport.iata_code || 'N/A'}: ${airport.name}`
            }, {
                preset: 'islands#circleIcon',
                iconColor: color
            });
            
            clusterer.add(placemark);
        });

        map.geoObjects.add(clusterer);

        if (clusterer.getBounds()) {
            map.setBounds(clusterer.getBounds(), {
                checkZoomRange: true,
                zoomMargin: 50
            });
        }
        
    } else {
        status.textContent = 'Нет аэропортов для отображения';
    }
}
function searchAirportsManual() {
    const input = document.getElementById('searchInput');
    const event = new Event('input');
    input.dispatchEvent(event);
}
</script>

<?php include 'includes/footer.php'; ?>