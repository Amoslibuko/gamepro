<?php
// =========================================================================
// GAME PRO - Global Core Database Engine (Reusable Module)
// =========================================================================

class CoreDatabase {
    private $host = "localhost";
    private $db_name = "gamepro"; // Updated to match your exact database name
    private $username = "root";
    private $password = ""; // Default XAMPP Configuration
    protected $pdo = null;

    /**
     * Instantiates and caches the primary PDO Database thread handler
     */
    public function connect() {
        if ($this->pdo === null) {
            try {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
                $this->pdo = new PDO($dsn, $this->username, $this->password, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                header('Content-Type: application/json');
                echo json_encode(["success" => false, "error" => "Global Engine Offline: " . $e->getMessage()]);
                exit;
            }
        }
        return $this->pdo;
    }

    /**
     * Reusable Utility Helper to run parameterized queries safely (SELECT)
     */
    public function selectQuery($sql, $params = []) {
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Reusable Utility Helper to run mutation operations safely (INSERT/UPDATE/DELETE)
     */
    public function executeQuery($sql, $params = []) {
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute($params);
    }
}
?>