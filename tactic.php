<?php
// =========================================================================
// GAMEPRO - Tactical Match Prep & Roster Camp Middleware Router
// =========================================================================
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Load your core shared database utility engine
require_once 'database.php';
$db = new CoreDatabase();

// Grab payload strings transferred via JavaScript fetch streams
$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? '';

try {
    switch ($action) {
        case 'save_tactics':
            $sql = "INSERT INTO tactical_prep (opponent_weakness, exploit_strategy, last_match_weakness, team_correction, match_formation, match_strategy) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $success = $db->executeQuery($sql, [
                $input['opponent_weakness'] ?? '',
                $input['exploit_strategy'] ?? '',
                $input['last_match_weakness'] ?? '',
                $input['team_correction'] ?? '',
                $input['match_formation'] ?? '',
                $input['match_strategy'] ?? ''
            ]);
            echo json_encode(["success" => $success]);
            break;

        case 'add_player':
            if (empty($input['player_name'])) {
                echo json_encode(["success" => false, "message" => "Missing name parameter"]);
                exit;
            }
            $sql = "INSERT INTO squad_roster (player_name, status) VALUES (?, ?)";
            $success = $db->executeQuery($sql, [$input['player_name'], $input['status'] ?? 'ready']);
            echo json_encode(["success" => $success]);
            break;

        case 'get_roster':
            $data = $db->selectQuery("SELECT id, player_name, status FROM squad_roster ORDER BY id DESC");
            echo json_encode(["success" => true, "data" => $data]);
            break;

        case 'save_training':
            $sql = "INSERT INTO training_logs (training_date, training_time, focus_type, selected_drills, coaching_directives) 
                    VALUES (?, ?, ?, ?, ?)";
            $success = $db->executeQuery($sql, [
                $input['training_date'],
                $input['training_time'],
                $input['focus_type'],
                $input['selected_drills'] ?? '',
                $input['coaching_directives'] ?? ''
            ]);
            echo json_encode(["success" => $success]);
            break;

        case 'get_training':
            $data = $db->selectQuery("SELECT * FROM training_logs ORDER BY id DESC");
            echo json_encode(["success" => true, "data" => $data]);
            break;

        case 'delete_training':
            $sql = "DELETE FROM training_logs WHERE id = ?";
            $success = $db->executeQuery($sql, [$input['id']]);
            echo json_encode(["success" => $success]);
            break;
case 'delete_player':

    $sql = "DELETE FROM squad_roster WHERE id = ?";

    $success = $db->executeQuery($sql, [
        $input['id']
    ]);

    echo json_encode([
        "success" => $success
    ]);

    break;

    echo json_encode([
        "success" => $success
    ]);

    break;
        default:
            echo json_encode(["success" => false, "message" => "Unknown backend action parameter"]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Database operation execution failure: " . $e->getMessage()]);
}
?>