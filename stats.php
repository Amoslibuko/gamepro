<?php
// =========================================================================
// GAMEPRO - Direct Live Tactical Stats Router Interface Engine - stats.php
// =========================================================================
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? '';

try {
    // DIRECT ISOLATED CONNECTION
    $dsn = "mysql:host=localhost;dbname=gamepro;charset=utf8mb4";
    $username = "root"; 
    $password = ""; // Change to your local DB password if you set one
    
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    switch ($action) {
        case 'save_match_stats':
            $sql = "INSERT INTO match_stats (
                        match_context, goals, misses, shots, assists, 
                        seven_m_goals, seven_m_shots, saves, blocks, 
                        steals, turnovers, errors, suspensions, notes
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $input['match_context'],
                intval($input['goals']),
                intval($input['misses']),
                intval($input['shots']),
                intval($input['assists']),
                intval($input['seven_m_goals']),
                intval($input['seven_m_shots']),
                intval($input['saves']),
                intval($input['blocks']),
                intval($input['steals']),
                intval($input['turnovers']),
                intval($input['errors']),
                intval($input['suspensions']),
                $input['notes']
            ]);

            echo json_encode(["success" => $success]);
            break;

        case 'get_archived_matches':
            // MAGIC HAPPENS HERE: Only select rows where the record's 'created_at' timestamp 
            // is greater than or equal to (NOW minus 20 minutes).
            $sql = "SELECT * FROM match_stats 
                    WHERE created_at >= NOW() - INTERVAL 20 MINUTE 
                    ORDER BY id DESC";
                    
            $stmt = $pdo->query($sql);
            $rows = $stmt->fetchAll();
            
            echo json_encode(["success" => true, "matches" => $rows]);
            break;

        default:
            echo json_encode(["success" => false, "message" => "Target route action unrecognized."]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Exception Error: " . $e->getMessage()]);
}
?>