<?php
session_start();
require_once 'config/database.php';

class Registration {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function register($data) {
        // Check if email already exists
        $check_email = "SELECT shareholder_id FROM shareholders WHERE email = :email";
        $stmt = $this->conn->prepare($check_email);
        $stmt->bindParam(':email', $data['email']);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email address already registered'];
        }
        
        // Check if ID number already exists
        $check_id = "SELECT shareholder_id FROM shareholders WHERE id_number = :id_number";
        $stmt = $this->conn->prepare($check_id);
        $stmt->bindParam(':id_number', $data['id_number']);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'ID number already registered'];
        }
        
        // Check if phone number already exists
        $check_phone = "SELECT shareholder_id FROM shareholders WHERE phone = :phone";
        $stmt = $this->conn->prepare($check_phone);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Phone number already registered'];
        }
        
        // Generate unique member number
        $member_number = $this->generateMemberNumber();
        
        // Hash the PIN
        $hashed_pin = password_hash($data['pin'], PASSWORD_DEFAULT);
        
        // Full name
        $full_name = trim($data['firstname'] . ' ' . $data['lastname']);
        
        // Address
        $address = $data['county'] . ', Kenya';
        
        // Insert new shareholder
        $query = "INSERT INTO shareholders (
            member_number, 
            full_name, 
            id_number, 
            phone, 
            email, 
            address, 
            occupation, 
            monthly_contribution, 
            total_savings, 
            shares_units, 
            registration_date, 
            status, 
            pin_code,
            created_at
        ) VALUES (
            :member_number,
            :full_name,
            :id_number,
            :phone,
            :email,
            :address,
            :occupation,
            0,
            0,
            0,
            CURDATE(),
            'active',
            :pin_code,
            NOW()
        )";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':member_number', $member_number);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':id_number', $data['id_number']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':occupation', $data['occupation']);
        $stmt->bindParam(':pin_code', $hashed_pin);
        
        if($stmt->execute()) {
            $shareholder_id = $this->conn->lastInsertId();
            
            // Log the registration
            $this->logRegistration($shareholder_id, $member_number);
            
            return [
                'success' => true, 
                'message' => 'Registration successful! Your member number is: ' . $member_number,
                'member_number' => $member_number,
                'shareholder_id' => $shareholder_id
            ];
        } else {
            return ['success' => false, 'message' => 'Registration failed. Please try again.'];
        }
    }
    
    private function generateMemberNumber() {
        $year = date('Y');
        $prefix = 'SH';
        
        // Get the latest member number
        $query = "SELECT member_number FROM shareholders WHERE member_number LIKE '$prefix-$year-%' ORDER BY member_number DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $last_number = intval(substr($row['member_number'], -4));
            $new_number = str_pad($last_number + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $new_number = '0001';
        }
        
        return $prefix . '-' . $year . '-' . $new_number;
    }
    
    private function logRegistration($shareholder_id, $member_number) {
        $query = "INSERT INTO audit_log (user_type, user_id, action, description, ip_address) 
                  VALUES ('shareholder', :user_id, 'registration', :description, :ip_address)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $shareholder_id);
        $description = "New member registered with number: " . $member_number;
        $stmt->bindParam(':description', $description);
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
        $stmt->bindParam(':ip_address', $ip_address);
        $stmt->execute();
    }
}

// Initialize database connection
$database = new Database();
$db = $database->getConnection();
$registration = new Registration($db);

// Handle registration request
if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validate required fields
    $required_fields = ['firstname', 'lastname', 'email', 'phone', 'id_number', 'county', 'occupation', 'pin', 'confirm_pin'];
    $missing = [];
    
    foreach($required_fields as $field) {
        if(empty($_POST[$field])) {
            $missing[] = $field;
        }
    }
    
    if(!empty($missing)) {
        $_SESSION['register_error'] = 'Please fill in all required fields';
        $_SESSION['register_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
    
    // Validate PIN match
    if($_POST['pin'] !== $_POST['confirm_pin']) {
        $_SESSION['register_error'] = 'PIN numbers do not match';
        $_SESSION['register_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
    
    // Validate PIN format (4 digits)
    if(strlen($_POST['pin']) != 4 || !ctype_digit($_POST['pin'])) {
        $_SESSION['register_error'] = 'PIN must be exactly 4 digits';
        $_SESSION['register_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
    
    // Validate email format
    if(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = 'Please enter a valid email address';
        $_SESSION['register_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
    
    // Validate phone number (Kenyan format)
    $phone = $_POST['phone'];
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if(strlen($phone) < 10 || strlen($phone) > 12) {
        $_SESSION['register_error'] = 'Please enter a valid phone number';
        $_SESSION['register_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
    
    // Validate ID number
    if(strlen($_POST['id_number']) < 5 || strlen($_POST['id_number']) > 10 || !ctype_digit($_POST['id_number'])) {
        $_SESSION['register_error'] = 'Please enter a valid ID number';
        $_SESSION['register_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
    
    // Check terms agreement
    if(!isset($_POST['terms'])) {
        $_SESSION['register_error'] = 'You must agree to the Terms of Service and Privacy Policy';
        $_SESSION['register_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
    
    // Attempt registration
    $result = $registration->register($_POST);
    
    if($result['success']) {
        // Clear any previous errors and form data
        unset($_SESSION['register_error']);
        unset($_SESSION['register_data']);
        
        // Set success message
        $_SESSION['register_success'] = $result['message'];
        $_SESSION['register_member_number'] = $result['member_number'];
        
        // Optional: Auto-login after registration
        $_SESSION['registration_complete'] = true;
        $_SESSION['new_member_number'] = $result['member_number'];
        
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['register_error'] = $result['message'];
        $_SESSION['register_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
}

// If someone accesses this file directly without POST data
header("Location: index.php");
exit;
?>