
<?php
require_once 'config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$action = $_GET['action'] ?? '';

switch($action) {
    case 'search':
        searchAirports();
        break;
    case 'airport_info':
        getAirportInfo();
        break;
    case 'recent_updates':
        getRecentUpdates();
        break;
    default:
        echo json_encode(['error' => 'Неизвестное действие']);
}

function searchAirports() {
    global $conn;
    
    $q = $_GET['q'] ?? '';
    if(strlen($q) < 2) {
        echo json_encode([]);
        return;
    }
    
    $search = $conn->real_escape_string($q);
    $query = "SELECT * FROM airports 
              WHERE name LIKE '%$search%' 
                 OR iata_code LIKE '%$search%' 
                 OR municipality LIKE '%$search%'
              LIMIT 20";
    
    $result = $conn->query($query);
    $airports = [];
    
    while($row = $result->fetch_assoc()) {
        $airports[] = $row;
    }
    
    echo json_encode($airports);
}

function getAirportInfo() {
    global $conn;
    
    $airport_id = intval($_GET['id'] ?? 0);
    if($airport_id <= 0) {
        echo json_encode(['error' => 'Неверный ID']);
        return;
    }
    
    $info = $conn->query("
        SELECT * FROM airport_info 
        WHERE airport_id = $airport_id 
        ORDER BY updated_at DESC 
        LIMIT 1
    ")->fetch_assoc();
    
    $stats = $conn->query("
        SELECT 
            COUNT(*) as total_updates,
            AVG(user_rating) as avg_rating,
            MAX(updated_at) as last_update
        FROM airport_info 
        WHERE airport_id = $airport_id
    ")->fetch_assoc();
    
    echo json_encode([
        'info' => $info,
        'stats' => $stats
    ]);
}

function getRecentUpdates() {
    global $conn;
    
    $limit = intval($_GET['limit'] ?? 10);
    $result = $conn->query("
        SELECT ai.*, a.name, a.iata_code 
        FROM airport_info ai 
        JOIN airports a ON ai.airport_id = a.id 
        ORDER BY ai.updated_at DESC 
        LIMIT $limit
    ");
    
    $updates = [];
    while($row = $result->fetch_assoc()) {
        $updates[] = $row;
    }
    
    echo json_encode($updates);
}
?>