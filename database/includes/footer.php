<footer class="footer">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 30px;">
                <div>
                    <h3 style="color: #4a148c; margin-bottom: 15px;">✈️ AirportLive</h3>
                    <p style="color: #666; max-width: 400px;">
                        Живая оперативная информация об аэропортах России<br>
                        от путешественников
                    </p>
                </div>
                
                <div>
                    <h4 style="color: #4a148c; margin-bottom: 15px;">📞 Свяжитесь с нами</h4>
                    <p style="color: #666;">
                        <i class="fas fa-envelope" style="color: #ff4081; margin-right: 10px;"></i>
                        airportlive@mail.ru
                    </p>
                </div>
                
                <div>
                    <h4 style="color: #4a148c; margin-bottom: 15px;">🔗 Быстрые ссылки</h4>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="index.php" style="color: #666; text-decoration: none; transition: color 0.3s;">
                            <i class="fas fa-home"></i> Главная
                        </a>
                        <a href="submit_info.php" style="color: #666; text-decoration: none; transition: color 0.3s;">
                            <i class="fas fa-plus-circle"></i> Добавить информацию
                        </a>
                    </div>
                </div>
            </div>
            
            <div style="border-top: 1px solid #f0e6f6; padding-top: 20px; text-align: center; color: #888;">
                <p>© 2026 AirportLive. Все права защищены.</p>
                <p style="font-size: 0.9em; margin-top: 10px;">
                    Информация предоставляется пользователями и может меняться в реальном времени
                </p>
            </div>
        </div>
    </footer>
    
    <script src="assets/js/main.js"></script>
    
    <?php if(isset($_GET['success'])): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        showNotification('✅ Спасибо! Ваша информация успешно добавлена.', 'success');
        const url = new URL(window.location);
        url.searchParams.delete('success');
        window.history.replaceState({}, '', url);
    });
    </script>
    <?php endif; ?>
    
</body>
</html>