    <?php
// login_process.php
session_name("admin_session"); // DAPAT PAREHO SA LAHAT
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dentacore');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Support password_verify (hashed) OR plain text
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            
            // SESSION ASSIGNMENT
            $_SESSION['user_id'] = $user['id'];
            
            // FIX: Palitan ang 'full_name' ng 'fullname' para mabasa ng admindashboard.php
            $_SESSION['fullname'] = $user['fullname']; 
            
            // Siguraduhing lowercase ang role para sa checking
            $role = strtolower(trim($user['role']));
            $_SESSION['role'] = $role;

            if ($role === 'admin') {
                header("Location: admindashboard.php");
                exit();
            } 
            elseif ($role === 'dentist') {
                header("Location: dentist.php");
                exit();
            } 
            elseif ($role === 'receptionist') {
                header("Location: receptionist.php");
                exit();
            } 
            else {
                header("Location: login.php?error=Invalid User Role");
                exit();
            }
        } else {
            header("Location: login.php?error=Incorrect Password");
            exit();
        }
    } else {
        header("Location: login.php?error=User not found");
        exit();
    }
}