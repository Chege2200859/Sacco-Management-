<?php
session_start();
require_once 'config/database.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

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
                $query = "SELECT * FROM admins WHERE (username = :username OR email = :username)";
                $id_field = 'admin_id';
                break;
            case 'employee':
                $query = "SELECT * FROM employees WHERE (employee_code = :username OR email = :username)";
                $id_field = 'employee_id';
                break;
            case 'member':
                $query = "SELECT * FROM shareholders WHERE member_number = :username";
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

// Initialize database connection
$database = new Database();
$db = $database->getConnection();
$auth = new Auth($db);

// Handle login request
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $user_type = trim($_POST['user_type'] ?? '');
    
    // Validate inputs
    if(empty($username) || empty($password) || empty($user_type)) {
        $_SESSION['login_error'] = 'All fields are required';
        header("Location: index.php");
        exit();
    }
    
    // Attempt login
    if($auth->login($username, $password, $user_type)) {
        // Clear any previous error
        unset($_SESSION['login_error']);
        
        // Redirect based on user type
        switch($user_type) {
            case 'admin':
                header("Location: pages/admin/dashboard.php");
                break;
            case 'employee':
                header("Location: pages/employee/dashboard.php");
                break;
            case 'member':
                header("Location: pages/shareholder/dashboard.php");
                break;
            default:
                header("Location: index.php");
                break;
        }
        exit();
    } else {
        // DEBUG: Check if user exists (MOVED INSIDE THE ELSE BLOCK)
        $debug_query = "";
        switch($user_type) {
            case 'admin':
                $debug_query = "SELECT * FROM admins WHERE (username = :username OR email = :username)";
                break;
            case 'employee':
                $debug_query = "SELECT * FROM employees WHERE (employee_code = :username OR email = :username)";
                break;
            case 'member':
                $debug_query = "SELECT * FROM shareholders WHERE member_number = :username";
                break;
        }
        
        if(!empty($debug_query)) {
            $debug_stmt = $db->prepare($debug_query);
            $debug_stmt->bindParam(':username', $username);
            $debug_stmt->execute();
            
            if($debug_stmt->rowCount() > 0) {
                $user = $debug_stmt->fetch(PDO::FETCH_ASSOC);
                error_log("===== LOGIN DEBUG =====");
                error_log("User found: " . ($user['username'] ?? $user['member_number'] ?? 'Unknown'));
                error_log("User type: " . $user_type);
                
                if($user_type == 'member') {
                    error_log("Stored PIN hash: " . $user['pin_code']);
                    error_log("PIN entered: " . $password);
                    error_log("PIN verify result: " . (password_verify($password, $user['pin_code']) ? 'true' : 'false'));
                } else {
                    error_log("Stored password hash: " . $user['password']);
                    error_log("Password entered: " . $password);
                    error_log("Password verify result: " . (password_verify($password, $user['password']) ? 'true' : 'false'));
                }
                error_log("======================");
            } else {
                error_log("===== LOGIN DEBUG =====");
                error_log("User NOT found: " . $username);
                error_log("User type: " . $user_type);
                error_log("======================");
            }
        }
        
        // Login failed
        $_SESSION['login_error'] = 'Invalid credentials. Please check your username/email and password.';
        header("Location: index.php");
        exit();
    }
}

// If someone accesses this file directly without POST data
header("Location: index.php");
exit;
?>