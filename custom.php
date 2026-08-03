<?php
// =========================================================================
// GAMEPRO - Optimized Roster Matrix 
// =========================================================================
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'database.php';

$pdo = null;
if (isset($conn) && $conn instanceof PDO) { $pdo = $conn; }
elseif (isset($db) && $db instanceof PDO) { $pdo = $db; }
elseif (isset($database) && $database instanceof PDO) { $pdo = $database; }
else {
    global $conn, $db, $database;
    $pdo = $conn ?? $db ?? $database ?? null;
}

if (!$pdo) {
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=gamepro;charset=utf8mb4", "root", "", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "Database controller link offline."]);
        exit;
    }
}

$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? '';

try {
    switch ($action) {
        
        case 'fetch_player_discipline':
            $stmt = $pdo->query("SELECT * FROM discipline_metrics ORDER BY id DESC");
            $records = $stmt->fetchAll();
            echo json_encode(["success" => true, "records" => $records]);
            break;

        case 'register_new_player':
            $playerName = trim($input['player_name'] ?? '');
            if (empty($playerName)) {
                throw new Exception("Player identifier field cannot be submitted blank.");
            }
            
            $sql = "INSERT INTO discipline_metrics (
                        player_name, church_attendance, training_attendance, 
                        character_measure, game_mood, respect_level, tactical_discipline
                    ) VALUES (?, 'Excellent', 'Fully Present', 'Role Model', 'Highly Focused', 'Perfect', 'Follows Plan')";
            
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([$playerName]);
            echo json_encode(["success" => $success]);
            break;

        case 'update_player_metrics_row':
            $id = intval($input['id'] ?? 0);
            if (!$id) {
                throw new Exception("Target record identification token is missing.");
            }
            
            $sql = "UPDATE discipline_metrics SET 
                        church_attendance = ?, 
                        training_attendance = ?, 
                        character_measure = ?, 
                        game_mood = ?, 
                        respect_level = ?, 
                        tactical_discipline = ? 
                    WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $input['church'] ?? 'Excellent',
                $input['training'] ?? 'Fully Present',
                $input['character'] ?? 'Role Model',
                $input['mood'] ?? 'Highly Focused',
                $input['respect'] ?? 'Perfect',
                $input['tactical'] ?? 'Follows Plan',
                $id
            ]);
            echo json_encode(["success" => $success]);
            break;

        // New Backend Row Deletion Action Rule
        case 'delete_player_record':
            $id = intval($input['id'] ?? 0);
            if (!$id) {
                throw new Exception("Target context record verification identifier missing.");
            }

            $stmt = $pdo->prepare("DELETE FROM discipline_metrics WHERE id = ?");
            $success = $stmt->execute([$id]);
            echo json_encode(["success" => $success]);
            break;

        case 'submit_anonymous_feedback':
            $category = trim($input['category'] ?? '');
            $message = trim($input['message'] ?? '');
            
            if (empty($category) || empty($message)) {
                throw new Exception("Mandatory input variables were left blank.");
            }
            
            $stmt = $pdo->prepare("INSERT INTO anonymous_feedback (category, message) VALUES (?, ?)");
            $success = $stmt->execute([$category, $message]);
            echo json_encode(["success" => $success]);
            break;

        default:
            echo json_encode(["success" => false, "message" => "Endpoint action parameters unmapped."]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>