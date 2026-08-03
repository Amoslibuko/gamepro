<?php
// =========================================================================
// GAMEPRO - Live Tactical Field Whiteboard Middleware Router
// =========================================================================
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'database.php';
$db = new CoreDatabase();

$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? '';

try {
    switch ($action) {
        case 'save_only_board':
            // Overwrite and execute only the whiteboard parameters
            $db->executeQuery("DELETE FROM board_state"); 
            $sqlBoard = "INSERT INTO board_state (formation_selected, ball_top, ball_left, ball_visible) VALUES (?, ?, ?, ?)";
            $success = $db->executeQuery($sqlBoard, [
                $input['formation'], $input['ball_top'], $input['ball_left'], $input['ball_visible'] ? 1 : 0
            ]);
            echo json_encode(["success" => $success]);
            break;

        case 'save_only_roster':
            // Execute updates only for player positions and statuses
            if (!empty($input['roster'])) {
                foreach ($input['roster'] as $item) {
                    $sqlRoster = "UPDATE tactical_roster 
                                  SET player_name = ?, custom_position = ?, readiness_status = ? 
                                  WHERE position_key = ?";
                    $db->executeQuery($sqlRoster, [
                        $item['name'], $item['position'], $item['status'], $item['key']
                    ]);
                }
            }
            echo json_encode(["success" => true]);
            break;

        case 'load_board':
            $board = $db->selectQuery("SELECT * FROM board_state LIMIT 1");
            $roster = $db->selectQuery("SELECT * FROM tactical_roster");
            echo json_encode([
                "success" => true,
                "board" => !empty($board) ? $board[0] : null,
                "roster" => $roster
            ]);
            break;

        default:
            echo json_encode(["success" => false, "message" => "Invalid specialized action router option."]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
?>