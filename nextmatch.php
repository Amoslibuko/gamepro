<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'database.php';
$db = new CoreDatabase();

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        // Fetch the active master fixture entry row
        $data = $db->selectQuery("SELECT * FROM `next_fixtures` WHERE `id` = 1 LIMIT 1");
        if (!empty($data)) {
            echo json_encode(["success" => true, "data" => $data[0]]);
        } else {
            echo json_encode(["success" => false, "message" => "No record row instantiated yet."]);
        }
    } 
    
    elseif ($method === 'POST') {
        // Intercept incoming application/json body frames
        $input = json_decode(file_get_contents("php://input"), true);
        
        if (!empty($input['opponent']) && !empty($input['match_time'])) {
            $sql = "UPDATE `next_fixtures` 
                    SET `opponent_name` = ?, `match_datetime` = ? 
                    WHERE `id` = 1";
            
            $success = $db->executeQuery($sql, [
                $input['opponent'], 
                $input['match_time']
            ]);
            
            echo json_encode(["success" => $success, "message" => "Match setup committed successfully!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Missing required operational parameters."]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "API Exception encountered: " . $e->getMessage()]);
}
?>