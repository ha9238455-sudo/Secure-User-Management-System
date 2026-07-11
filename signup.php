<?php
// Database connection file ko include karna
require_once 'config.php';

$message = "";

// Jab user register button par click karega
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Inputs ko sanitize karna (Basic Security)
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Input fields check karna ki khali toh nahi hain
    if (!empty($username) && !empty($email) && !empty($password)) {
        
        // 1. Password ko hash karna (Security for Passwords)
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // 2. SQL Injection se bachne ke liye PREPARED STATEMENT use karna
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            // Parameters ko bind karna ("sss" matlab 3 strings)
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            // Query execute karna
            if ($stmt->execute()) {
                $message = "<p style='color: green;'>Registration successful! <a href='login.php'>Login here</a></p>";
            } else {
                $message = "<p style='color: red;'>Error: Username or Email already exists.</p>";
            }
            
            // Statement close karna
            $stmt->close();
        }
    } else {
        $message = "<p style='color: red;'>Please fill all the fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Signup</title>
    <style>
        /* CSS Grid structure as mentioned in your project card */
        body { font-family: Arial, sans-serif; background-color: #1a1a2e; color: #fff; display: grid; place-items: center; height: 100vh; margin: 0; }
        .signup-container { background: #161625; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); width: 320px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border-radius: 4px; border: 1px solid #333; background: #222; color: #fff; }
        .btn { width: 100%; padding: 10px; background: #007bff; border: none; color: white; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="signup-container">
    <h2>Secure Signup</h2>
    <?php echo $message; ?>
    <form action="signup.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>
</div>

</body>
</html>
