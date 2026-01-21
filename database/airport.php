
<?php
require_once 'config/database.php';
include 'includes/header.php';

$airport_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Получение информации об аэропорте
$airport = $conn->query("SELECT * FROM airports WHERE id = $airport_id")->fetch_assoc();

if (!$airport) {
    echo "<div class='container'><div class='alert alert-error'>Аэропорт не найден</div></div>";
    include 'includes/footer.php';
    exit;
}

// Получение последней информации от пользователей
$latest_info = $conn->query("
    SELECT * FROM airport_info 
    WHERE airport_id = $airport_id 
    ORDER BY updated_at DESC 
    LIMIT 1
")->fetch_assoc();

// Получение всех отзывов
$reviews = $conn->query("
    SELECT * FROM airport_info 
    WHERE airport_id = $airport_id AND user_comment IS NOT NULL 
    ORDER BY created_at DESC 
    LIMIT 20
");

// Статистика обновлений
$stats = $conn->query("
    SELECT 
        COUNT(*) as total_updates,
        COUNT(DISTINCT DATE(created_at)) as active_days,
        MIN(created_at) as first_update,
        MAX(created_at) as last_update
    FROM airport_info 
    WHERE airport_id = $airport_id
")->fetch_assoc();
?>

<div class="container">
    <div class="airport-detail">
        <div class="airport-hero">
            <h1><?php echo htmlspecialchars($airport['name']); ?></h1>
            <p style="font-size: 1.2em; opacity: 0.9;">
                <?php echo htmlspecialchars($airport['municipality'] . ', ' . $airport['region_name']); ?>
            </p>
            <div class="iata-large"><?php echo $airport['iata_code']; ?></div>
            
            <?php if($latest_info): ?>
            <div style="margin-top: 30px; display: inline-block; background: rgba(255,255,255,0.2); padding: 15px 30px; border-radius: 15px; backdrop-filter: blur(10px);">
                <div style="font-size: 1.1em; margin-bottom: 10px;">Последнее обновление</div>
                <div style="font-size: 0.9em; opacity: 0.8;">
                    <?php echo date('d.m.Y H:i', strtotime($latest_info['updated_at'])); ?>
                    от <?php echo htmlspecialchars($latest_info['user_name']); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div style="padding: 40px; display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div>
                <h2 style="color: #4a148c; margin-bottom: 25px; border-bottom: 2px solid #f0e6f6; padding-bottom: 10px;">
                    📊 Текущая обстановка
                </h2>
                
                <?php if($latest_info): ?>
                <div class="current-status" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
                    <div class="status-item" style="background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <div style="font-size: 0.9em; color: #666; margin-bottom: 8px;">⏱️ Досмотр</div>
                        <div style="font-size: 1.5em; font-weight: 700; color: #7b1fa2;">
                            <?php echo htmlspecialchars($latest_info['security_wait_time'] ?: 'Нет данных'); ?>
                        </div>
                        <?php if($latest_info['security_status']): ?>
                        <div class="status-badge" style="background: <?php 
                            switch($latest_info['security_status']) {
                                case 'Низкая': echo '#e8f5e9'; break;
                                case 'Средняя': echo '#fff3e0'; break;
                                case 'Высокая': echo '#ffebee'; break;
                                default: echo '#f5f5f5';
                            }
                        ?>; color: <?php 
                            switch($latest_info['security_status']) {
                                case 'Низкая': echo '#2e7d32'; break;
                                case 'Средняя': echo '#ef6c00'; break;
                                case 'Высокая': echo '#d32f2f'; break;
                                default: echo '#666';
                            }
                        ?>; margin-top: 10px;">
                            <?php echo htmlspecialchars($latest_info['security_status']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="status-item" style="background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <div style="font-size: 0.9em; color: #666; margin-bottom: 8px;">📋 Регистрация</div>
                        <div style="font-size: 1.5em; font-weight: 700; color: #ff4081;">
                            <?php echo htmlspecialchars($latest_info['checkin_status'] ?: 'Нет данных'); ?>
                        </div>
                    </div>
                    
                    <div class="status-item" style="background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <div style="font-size: 0.9em; color: #666; margin-bottom: 8px;">👥 Залы</div>
                        <div style="font-size: 1.5em; font-weight: 700; color: #9c27b0;">
                            <?php echo htmlspecialchars($latest_info['hall_crowd'] ?: 'Нет данных'); ?>
                        </div>
                    </div>
                </div>
                
                <?php if($latest_info['user_tip']): ?>
                <div class="user-tip" style="background: linear-gradient(135deg, #fce4ec, #f3e5f5); padding: 25px; border-radius: 15px; margin-bottom: 30px; border-left: 5px solid #ff4081;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <i class="fas fa-lightbulb" style="font-size: 1.5em; color: #ff9800;"></i>
                        <h3 style="margin: 0; color: #4a148c;">💡 Полезный совет</h3>
                    </div>
                    <p style="font-size: 1.1em; line-height: 1.6; color: #555;">
                        "<?php echo htmlspecialchars($latest_info['user_tip']); ?>"
                    </p>
                    <div style="text-align: right; margin-top: 15px; font-style: italic; color: #888;">
                        — <?php echo htmlspecialchars($latest_info['user_name']); ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php else: ?>
                <div style="text-align: center; padding: 50px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <i class="fas fa-info-circle" style="font-size: 3em; color: #ccc; margin-bottom: 20px;"></i>
                    <h3 style="color: #666;">Информация отсутствует</h3>
                    <p style="color: #888; margin-bottom: 25px;">Будьте первым, кто поделится актуальной информацией!</p>
                </div>
                <?php endif; ?>
                
                <div class="form-container" style="margin-top: 40px;">
                    <h2 style="color: #4a148c; margin-bottom: 25px;">📝 Поделитесь информацией</h2>
                    <form action="process_submit.php" method="POST">
                        <input type="hidden" name="airport_id" value="<?php echo $airport_id; ?>">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label for="user_name">Имя</label>
                                <input type="text" id="user_name" name="user_name" class="form-control" placeholder="Введите ваше имя">
                            </div>
                            
                            <div class="form-group">
                                <label for="security_wait_time">⏱️ Время ожидания досмотра</label>
                                <select id="security_wait_time" name="security_wait_time" class="form-control">
                                    <option value="">Выберите время</option>
                                    <option value="0-15 мин">0-15 минут</option>
                                    <option value="15-30 мин">15-30 минут</option>
                                    <option value="30-60 мин">30-60 минут</option>
                                    <option value="1-2 часа">1-2 часа</option>
                                    <option value="2+ часа">Более 2 часов</option>
                                </select>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label for="security_status">Нагрузка досмотра</label>
                                <select id="security_status" name="security_status" class="form-control">
                                    <option value="">Выберите</option>
                                    <option value="Низкая">Низкая</option>
                                    <option value="Средняя">Средняя</option>
                                    <option value="Высокая">Высокая</option>
                                    <option value="Очень высокая">Очень высокая</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="checkin_status">Регистрация</label>
                                <select id="checkin_status" name="checkin_status" class="form-control">
                                    <option value="">Выберите</option>
                                    <option value="Свободно">Свободно</option>
                                    <option value="Средняя загрузка">Средняя загрузка</option>
                                    <option value="Загружено">Загружено</option>
                                    <option value="Закрыто">Закрыто</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="hall_crowd">Заполненность залов</label>
                                <select id="hall_crowd" name="hall_crowd" class="form-control">
                                    <option value="">Выберите</option>
                                    <option value="Пусто">Пусто</option>
                                    <option value="Мало людей">Мало людей</option>
                                    <option value="Средне">Средне</option>
                                    <option value="Много людей">Много людей</option>
                                    <option value="Очень много">Очень много</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="user_tip">💡 Полезный совет для других путешественников</label>
                            <textarea id="user_tip" name="user_tip" class="form-control" rows="3" 
                                      placeholder="Например: 'Кофе в кафе у выхода 3 очень хороший', 'Бесплатный Wi-Fi работает отлично', 'Есть удобные розетки у стоек 12-14'"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>⭐ Оцените ваш опыт (1-5)</label>
                            <div class="star-rating">
                                <input type="radio" id="star5" name="user_rating" value="5">
                                <label for="star5" title="Отлично">★</label>
                                
                                <input type="radio" id="star4" name="user_rating" value="4">
                                <label for="star4" title="Хорошо">★</label>
                                
                                <input type="radio" id="star3" name="user_rating" value="3">
                                <label for="star3" title="Нормально">★</label>
                                
                                <input type="radio" id="star2" name="user_rating" value="2">
                                <label for="star2" title="Плохо">★</label>
                                
                                <input type="radio" id="star1" name="user_rating" value="1">
                                <label for="star1" title="Ужасно">★</label>
                            </div>
                            <div id="ratingValue" style="margin-top: 10px; font-weight: bold; color: #ff9800;"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="user_comment">✍️ Ваш отзыв</label>
                            <textarea id="user_comment" name="user_comment" class="form-control" rows="4" 
                                      placeholder="Поделитесь подробностями вашего опыта, замечаниями или советами..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn" style="width: 100%; padding: 18px; font-size: 1.1em;">
                            <i class="fas fa-paper-plane"></i> Отправить информацию
                        </button>
                    </form>
                </div>
                
                <!-- Отзывы пользователей -->
                <?php if($reviews->num_rows > 0): ?>
                <div class="reviews-container" style="margin-top: 50px;">
                    <h2 style="color: #4a148c; margin-bottom: 25px; border-bottom: 2px solid #f0e6f6; padding-bottom: 10px;">
                        💬 Отзывы путешественников
                    </h2>
                    
                    <?php while($review = $reviews->fetch_assoc()): ?>
                    <div class="review-card fade-in">
                        <div class="review-header">
                            <div>
                                <span class="review-author"><?php echo htmlspecialchars($review['user_name']); ?></span>
                                <div class="review-date">
                                    <?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?>
                                </div>
                            </div>
                            <?php if($review['user_rating']): ?>
                            <div class="review-rating">
                                <?php echo str_repeat('★', $review['user_rating']) . str_repeat('☆', 5 - $review['user_rating']); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if($review['security_wait_time']): ?>
                        <div style="margin: 10px 0; font-size: 0.9em;">
                            <span style="background: #e8f5e9; padding: 3px 8px; border-radius: 5px; margin-right: 10px;">
                                ⏱️ <?php echo htmlspecialchars($review['security_wait_time']); ?>
                            </span>
                            <?php if($review['checkin_status']): ?>
                            <span style="background: #f3e5f5; padding: 3px 8px; border-radius: 5px;">
                                📋 <?php echo htmlspecialchars($review['checkin_status']); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <div class="review-comment" style="margin-top: 15px; line-height: 1.6;">
                            <?php echo nl2br(htmlspecialchars($review['user_comment'])); ?>
                        </div>
                        
                        <?php if($review['user_tip']): ?>
                        <div style="margin-top: 15px; padding: 10px 15px; background: #fff8e1; border-radius: 8px; border-left: 3px solid #ffb300;">
                            <strong>💡 Совет:</strong> <?php echo htmlspecialchars($review['user_tip']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Боковая панель -->
            <div>
                <div class="sidebar" style="position: sticky; top: 20px;">
                    <!-- Информация об аэропорте -->
                    <div class="info-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 25px;">
                        <h3 style="color: #4a148c; margin-bottom: 20px; font-size: 1.3em;">ℹ️ Информация</h3>
                        <div class="info-list">
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0e6f6;">
                                <span style="color: #666;">Код ИАТА:</span>
                                <span style="font-weight: 600; color: #7b1fa2;"><?php echo $airport['iata_code']; ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0e6f6;">
                                <span style="color: #666;">Код ИКАО:</span>
                                <span style="font-weight: 600;"><?php echo $airport['icao_code']; ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0e6f6;">
                                <span style="color: #666;">Тип:</span>
                                <span style="font-weight: 600;"><?php echo $airport['type']; ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0e6f6;">
                                <span style="color: #666;">Высота:</span>
                                <span style="font-weight: 600;"><?php echo $airport['elevation_ft']; ?> ft</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 12px 0;">
                                <span style="color: #666;">Регион:</span>
                                <span style="font-weight: 600;"><?php echo htmlspecialchars($airport['region_name']); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Статистика -->
                    <div class="stats-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 25px;">
                        <h3 style="color: #4a148c; margin-bottom: 20px; font-size: 1.3em;">📈 Статистика</h3>
                        <div class="stats-list">
                            <div style="margin-bottom: 15px;">
                                <div style="font-size: 0.9em; color: #666;">Всего обновлений</div>
                                <div style="font-size: 1.8em; font-weight: 700; color: #ff4081;"><?php echo $stats['total_updates']; ?></div>
                            </div>
                            <div style="margin-bottom: 15px;">
                                <div style="font-size: 0.9em; color: #666;">Активных дней</div>
                                <div style="font-size: 1.8em; font-weight: 700; color: #7b1fa2;"><?php echo $stats['active_days']; ?></div>
                            </div>
                            <div style="margin-bottom: 15px;">
                                <div style="font-size: 0.9em; color: #666;">Первое обновление</div>
                                <div style="font-size: 1em; font-weight: 600; color: #555;">
                                    <?php echo $stats['first_update'] ? date('d.m.Y', strtotime($stats['first_update'])) : 'Нет данных'; ?>
                                </div>
                            </div>
                            <div>
                                <div style="font-size: 0.9em; color: #666;">Последнее обновление</div>
                                <div style="font-size: 1em; font-weight: 600; color: #555;">
                                    <?php echo $stats['last_update'] ? date('d.m.Y H:i', strtotime($stats['last_update'])) : 'Нет данных'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ссылки -->
                    <div class="links-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <h3 style="color: #4a148c; margin-bottom: 20px; font-size: 1.3em;">🔗 Полезные ссылки</h3>
                        <div class="links-list">
                            <?php if($airport['home_link']): ?>
                            <a href="<?php echo htmlspecialchars($airport['home_link']); ?>" target="_blank" 
                               style="display: block; padding: 12px 15px; background: #f3e5f5; margin-bottom: 10px; border-radius: 10px; text-decoration: none; color: #7b1fa2; font-weight: 500; transition: all 0.3s;">
                               <i class="fas fa-external-link-alt"></i> Официальный сайт
                            </a>
                            <?php endif; ?>
                            
                            <?php if($airport['wikipedia_link']): ?>
                            <a href="<?php echo htmlspecialchars($airport['wikipedia_link']); ?>" target="_blank" 
                               style="display: block; padding: 12px 15px; background: #f3e5f5; margin-bottom: 10px; border-radius: 10px; text-decoration: none; color: #7b1fa2; font-weight: 500; transition: all 0.3s;">
                               <i class="fab fa-wikipedia-w"></i> Wikipedia
                            </a>
                            <?php endif; ?>
                            
                            <a href="https://www.google.com/maps/search/?api=1&query=<?php echo $airport['latitude_deg']; ?>,<?php echo $airport['longitude_deg']; ?>" target="_blank" 
                               style="display: block; padding: 12px 15px; background: #f3e5f5; border-radius: 10px; text-decoration: none; color: #7b1fa2; font-weight: 500; transition: all 0.3s;">
                               <i class="fas fa-map-marked-alt"></i> Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    function updateTime() {
        const timeElements = document.querySelectorAll('.review-date');
        timeElements.forEach(el => {
            const dateText = el.textContent;
        });
    }
    
    setInterval(updateTime, 60000); //обновление карты

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>