<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure User Management System</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #0b0c10; color: #66fcf1; display: grid; place-items: center; height: 100vh; margin: 0; }
        .project-card { background: #1f2833; padding: 40px; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.5); width: 400px; text-align: left; border: 1px solid #45f3ff; }
        .tag { background: #007bff; color: white; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        h2 { color: #fff; margin-top: 15px; }
        p { color: #c5a059; font-size: 14px; line-height: 1.6; }
        .btn-group { display: flex; gap: 15px; margin-top: 25px; }
        .btn { flex: 1; padding: 12px; text-align: center; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-primary:hover { background: #0056b3; }
        .btn-secondary { border: 1px solid #007bff; color: #007bff; }
        .btn-secondary:hover { background: rgba(0,123,255,0.1); }
    </style>
</head>
<body>

<div class="project-card">
    <span class="tag">PHP PHP Core</span>
    <h2>Secure User Management System</h2>
    <p>A web application that completely secures the user signup, login, and logout processes. It uses Prepared Statements to protect the database from dangerous SQL Injection attacks.</p>
    
    <div class="btn-group">
        <a href="signup.php" class="btn btn-primary">Sign Up →</a>
        <a href="login.php" class="btn btn-secondary">View Login</a>
    </div>
</div>

</body>
</html>
