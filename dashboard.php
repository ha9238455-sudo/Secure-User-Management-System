<?php
// Session start karna
session_start();

// Check karna ki kya user logged in hai, agar nahi toh login page par bhejna
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #1a1a2e; color: #fff; text-align: center; padding-top: 50px; }
        .welcome-box { background: #161625; padding: 40px; display: inline-block; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); }
        .btn-logout { display: inline-block; padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 20px; }
        .btn-logout:hover { background: #c82333; }
    </style>
</head>
<body>

<div class="welcome-box">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>! 👋</h1>
    <p>Aapne Secure User Management System me successfully login kar liya hai.</p>
    <!-- Logout button -->
    <a href="logout.php" class="btn-logout">Logout</a>
</div>

</body>
</html>
