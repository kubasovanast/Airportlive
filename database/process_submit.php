
<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$airport_id = intval($_POST['airport_id'] ?? 0);
$user_name = clean_input($_POST['user_name'] ?? 'Аноним');
$security_wait_time = clean_input($_POST['security_wait_time'] ?? '');
$security_status = clean_input($_POST['security_status'] ?? '');
$checkin_status = clean_input($_POST['checkin_status'] ?? '');
$hall_crowd = clean_input($_POST['hall_crowd'] ?? '');
$weather = clean_input($_POST['weather'] ?? '');
$temperature = clean_input($_POST['temperature'] ?? '');
$user_tip = clean_input($_POST['user_tip'] ?? '');
$user_rating = intval($_POST['user_rating'] ?? 0);
$user_comment = clean_input($_POST['user_comment'] ?? '');

if ($airport_id <= 0) {
    die(json_encode(['success' => false, 'message' => 'Неверный аэропорт']));
}

if ($user_rating < 0 || $user_rating > 5) {
    $user_rating = 0;
}

$sql = "INSERT INTO airport_info (
    airport_id, user_name, security_wait_time, security_status, 
    checkin_status, hall_crowd, weather, temperature, 
    user_tip, user_rating, user_comment
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    'issssssssis',
    $airport_id, $user_name, $security_wait_time, $security_status,
    $checkin_status, $hall_crowd, $weather, $temperature,
    $user_tip, $user_rating, $user_comment
);

if ($stmt->execute()) {
    if ($security_wait_time) {
        $conn->query("INSERT INTO recent_updates (airport_id, info_type, info_value, user_name) 
                      VALUES ($airport_id, 'security_wait_time', '$security_wait_time', '$user_name')");
    }

    $airport = $conn->query("SELECT id, iata_code FROM airports WHERE id = $airport_id")->fetch_assoc();

    header("Location: airport.php?id=$airport_id&success=1");
    exit;
} else {
    die(json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $conn->error]));
}

$stmt->close();
$conn->close();
?>