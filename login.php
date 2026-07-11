<?php
// Session start karna taaki login state track ho sake
session_start();

// Database connection file ko include karna
require_once 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        
        // SQL Injection se bachne ke liye Prepared Statement
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            // Check karna ki kya user database me exist karta hai
            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                
                // Password verify karna (Hashed password check)
                if (password_verify($password, $user['password'])) {
                    
                    // Session variables set karna (Login state active)
                    $_SESSION['loggedin'] = true;
                    $_SESSION['id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    
                    // Dashboard page par redirect karna
                    header("location: dashboard.php");
                    exit;
                } else {
                    $message = "<p style='color: red;'>Invalid password.</p>";
                }
            } else {
                $message = "<p style='color: red;'>No account found with that username.</p>";
            }
            $stmt->close();
        }
    } else {
        $message = "<p style='color: red;'>Please fill all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #1a1a2e; color: #fff; display: grid; place-items: center; height: 100vh; margin: 0; }
        .login-container { background: #161625; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); width: 320px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border-radius: 4px; border: 1px solid #333; background: #222; color: #fff; }
        .btn { width: 100%; padding: 10px; background: #28a745; border: none; color: white; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn:hover { background: #218838; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Secure Login</h2>
    <?php echo $message; ?>
    <form action="login.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
    <p style="margin-top: 15px; font-size: 14px;">Don't have an account? <a href="signup.php" style="color: #007bff;">Signup here</a></p>
</div>

</body>
</html>
