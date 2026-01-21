
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');  
define('DB_PASS', 'Sql#525252!'); 
define('DB_NAME', 'airports_service');
// Подключения к бд
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("❌ Ошибка подключения к базе данных: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4"); // Установка кодировки

// Функция вывода
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}
?>