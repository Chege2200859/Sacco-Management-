<?php
class Database {
    private $host = "localhost";
    private $db_name = "kiahuho_sacco";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                                  $this->username, 
                                  $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// ===== AUTH CLASS - CHECK IF ALREADY EXISTS =====
if (!class_exists('Auth')) {
    class Auth {
        private $conn;
        
        public function __construct($db) {
            $this->conn = $db;
        }
        
        public function login($username, $password, $user_type) {
            $query = "";
            $id_field = "";
            
            switch($user_type) {
                case 'admin':
                    $query = "SELECT * FROM admins WHERE (username = :username OR email = :username) AND status = 'active'";
                    $id_field = 'admin_id';
                    break;
                case 'employee':
                    $query = "SELECT * FROM employees WHERE (employee_code = :username OR email = :username) AND status = 'active'";
                    $id_field = 'employee_id';
                    break;
                case 'member':
                    $query = "SELECT * FROM shareholders WHERE member_number = :username AND status = 'active'";
                    $id_field = 'shareholder_id';
                    break;
                default:
                    return false;
            }
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if($user_type == 'member') {
                    $password_verify = password_verify($password, $row['pin_code']);
                } else {
                    $password_verify = password_verify($password, $row['password']);
                }
                
                if($password_verify) {
                    $_SESSION['user_id'] = $row[$id_field];
                    $_SESSION['user_type'] = $user_type;
                    $_SESSION['username'] = $row['username'] ?? $row['member_number'] ?? $row['email'];
                    $_SESSION['full_name'] = $row['full_name'];
                    $_SESSION['member_number'] = $row['member_number'] ?? null;
                    $_SESSION['logged_in'] = true;
                    
                    $this->updateLastLogin($user_type, $row[$id_field]);
                    return true;
                }
            }
            return false;
        }
        
        private function updateLastLogin($user_type, $user_id) {
            $table = $user_type == 'member' ? 'shareholders' : $user_type . 's';
            $id_field = $user_type == 'member' ? 'shareholder_id' : $user_type . '_id';
            
            $query = "UPDATE {$table} SET last_login = NOW() WHERE {$id_field} = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            return $stmt->execute();
        }
    }
}

if (!class_exists('SessionManager')) {
    class SessionManager {
        public static function startSession() {
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
        }

        public static function isLoggedIn() {
            return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
        }

        public static function getUserType() {
            return $_SESSION['user_type'] ?? null;
        }

        public static function logout() {
            session_destroy();
            header("Location: ../index.php");
            exit();
        }
    }
}

// Start session
SessionManager::startSession();
?>