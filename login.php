<?php
include 'db_connect.php';
session_start();

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password']; // In production, use password_hash/verify

    // Basic check - Adjust table/column names to match your DB
    if ($username === "admin" && $password === "admin123") {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = "Administrator";
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f3f4f9; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border-radius: 32px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(255,255,255,0.3);
        }
        .form-control {
            border-radius: 16px;
            padding: 12px 20px;
            background: #f8f9fa;
            border: none;
        }
        .btn-login {
            border-radius: 16px;
            padding: 12px;
            font-weight: 600;
            background: #0061a4;
            border: none;
            color: white;
            transition: 0.3s;
        }
        .btn-login:hover { opacity: 0.9; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">Welcome Back</h3>
        <p class="text-muted small">Please enter your details</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger border-0 small py-2 rounded-pill text-center"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="small fw-bold text-muted ps-2 mb-1">Username</label>
            <input type="text" name="username" class="form-control" value='admin' required placeholder="admin">
        </div>
        <div class="mb-4">
            <label class="small fw-bold text-muted ps-2 mb-1">Password</label>
            <input type="password" name="password" class="form-control" required value='admin123' placeholder="••••••••">
        </div>
        <button type="submit" class="btn-login w-100 shadow">Sign In</button>
    </form>
</div>

</body>
</html>