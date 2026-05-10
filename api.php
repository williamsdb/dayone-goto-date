<?php
header('Content-Type: application/json');

// Load parameters
try {
    require 'config.php';
} catch (\Throwable $th) {
    die('config.php file not found. Have you renamed from config_dummy.php?');
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['year']) || !isset($input['month']) || !isset($input['day'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request. Please provide year, month, and day.']);
    exit;
}

$year = intval($input['year']);
$month = intval($input['month']);
$day = intval($input['day']);

try {
    // Connect to SQLite database
    $db = new SQLite3($dbPath, SQLITE3_OPEN_READONLY);

    // Query for matching entry
    $result = $db->query('
        SELECT ZUUID FROM ZENTRY 
        WHERE ZGREGORIANYEAR = ' . $year . ' 
        AND ZGREGORIANMONTH = ' . $month . ' 
        AND ZGREGORIANDAY = ' . $day . '
        AND ZJOURNAL = 1
        LIMIT 1
    ');
    $row = $result->fetchArray(SQLITE3_ASSOC);
    if ($row) {
        echo json_encode(['uuid' => $row['ZUUID']]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'No entry found for that date.']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
