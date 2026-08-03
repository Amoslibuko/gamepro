<?php
// =========================================================================
// GAMEPRO - Player Communication API Processor
// =========================================================================
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Pull in your core database connection strings safely
require_once 'database.php';

// Dynamically look for common connection variables initialized in your database.php file
$pdo = null;

/* Support your existing CoreDatabase class */
if (class_exists('CoreDatabase')) {

    $core = new CoreDatabase();
    $pdo = $core->connect();

}

/* Keep compatibility with other connection styles */
elseif (isset($conn) && $conn instanceof PDO) {

    $pdo = $conn;

}
elseif (isset($db) && $db instanceof PDO) {

    $pdo = $db;

}
elseif (isset($database) && $database instanceof PDO) {

    $pdo = $database;

}
else {

    global $conn, $db, $database;

    $pdo = $conn ?? $db ?? $database ?? null;

}
$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? '';

try {
    if (!$pdo) {
        throw new Exception("Database context fallback failed. Make sure database.php exposes its connection variable directly.");
    }

    switch ($action) {
        case 'send_broadcast':
            if (empty($input['category']) || empty($input['message'])) {
                echo json_encode(["success" => false, "message" => "Required request fields are missing."]);
                exit;
            }

            // Secure prepared statement injection query mapping
            $sql = "INSERT INTO player_communications (target_category, message_content) VALUES (:category, :message)";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                ':category' => $input['category'],
                ':message'  => $input['message']
            ]);

            echo json_encode(["success" => $success]);
            break;

        default:
            echo json_encode(["success" => false, "message" => "Invalid endpoint action configuration."]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Server Runtime Error: " . $e->getMessage()]);
}
?>