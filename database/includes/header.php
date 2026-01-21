
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аэропорты России - Оперативная обстановка</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- карта яндекса -->
    <script src="https://api-maps.yandex.ru/2.1/?apikey=65c64f4b-eb5f-42ad-84b0-077db4c40c9b&lang=ru_RU" type="text/javascript"></script>

    <style>
        body { font-family: 'Montserrat', sans-serif; }
        #map { 
            height: 400px; 
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 30px 0;
            position: relative;
        }
        .ymaps-2-1-79-map-copyrights-promo {
            display: none !important;
        }
        .ymaps-2-1-79-balloon {
            font-family: 'Montserrat', sans-serif !important;
            border-radius: 15px !important;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15) !important;
        }
        .map-balloon {
            min-width: 280px;
            padding: 0;
        }
        .map-balloon-header {
            background: linear-gradient(135deg, #7b1fa2, #6d1d43);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
            margin: -20px -20px 15px -20px;
        }
        .map-balloon-header h3 {
            margin: 0;
            font-size: 1.2em;
        }
        .airport-code-large {
            background: rgba(255,255,255,0.2);
            display: inline-block;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 8px;
        }
        .map-balloon-content {
            padding: 15px 0;
        }
        .map-balloon-content p {
            margin: 5px 0;
            color: #555;
        }
        .map-balloon-link {
            display: block;
            background: linear-gradient(135deg, #ff4081, #6d1d43);
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            margin-top: 15px;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 0.95em;
        }
        .map-balloon-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(123, 31, 162, 0.3);
        }
        .ymaps-2-1-79-zoom__button {
            background: white !important;
            border: 1px solid #e0e0e0 !important;
            border-radius: 8px !important;
            margin: 2px !important;
            width: 36px !important;
            height: 36px !important;
            font-size: 18px !important;
        }
        .ymaps-2-1-79-zoom__button:hover {
            background: #f8f8f8 !important;
        }
        .ymaps-2-1-79-copyrights-pane {
            opacity: 0.6 !important;
            font-size: 11px !important;
        }
    </style>
</head>
<body>
    <nav style="background: white; padding: 15px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <a href="index.php" style="text-decoration: none; color: #7b1fa2; font-weight: 700; font-size: 1.5em;">
                ✈️ AirportLive
            </a>
            <div style="display: flex; gap: 20px;">
                <a href="index.php" style="text-decoration: none; color: #4a148c; font-weight: 500; padding: 8px 16px; border-radius: 20px; transition: all 0.3s;">
                    <i class="fas fa-home"></i> Главная
                </a>
                <a href="#popular" style="text-decoration: none; color: #4a148c; font-weight: 500; padding: 8px 16px; border-radius: 20px; transition: all 0.3s;">
                    <i class="fas fa-star"></i> Популярные
                </a>
                <a href="#updates" style="text-decoration: none; color: #4a148c; font-weight: 500; padding: 8px 16px; border-radius: 20px; transition: all 0.3s;">
                    <i class="fas fa-sync"></i> Обновления
                </a>
                <a href="submit_info.php" style="background: linear-gradient(135deg, #c43477ff, #6d1d43); color: white; text-decoration: none; padding: 10px 24px; border-radius: 25px; font-weight: 600; transition: transform 0.3s;">
                    <i class="fas fa-plus-circle"></i> Добавить информацию
                </a>
            </div>
        </div>
    </nav>