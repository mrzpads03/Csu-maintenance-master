<?php
require_once __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "All fields are required.";
    } else {
        // Fetch user by username (active users only)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Verify password
        if ($user && $user['password'] === md5($password)) {

            $_SESSION['user'] = $user;

            // Role-based redirect
            if ($user['role'] === 'admin') {
                header('Location: admin_dashboard.php');
            } elseif ($user['role'] === 'lead_maintenance') {
                header('Location: maintenance_dashboard.php');
            } else {
                header('Location: technician_dashboard.php');
            }
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CSU Maintenance System - Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    font-family: Inter, system-ui, Segoe UI, Arial, sans-serif;
    background: url('assets/img/building-bg.jpg') no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.login-box {
    background: rgba(255,255,255,0.92);
    border-radius: 16px;
    padding: 28px 28px;
    box-shadow: 0 12px 32px rgba(2,8,23,0.18);
    width: 360px;
    text-align: center;
}
.logo {
    width: 100px;
    height: 100px;
    border-radius: 999px;
    margin-bottom: 14px;
}
h2 {
    margin: 0 0 10px;
    font-weight: 900;
}
input {
    width:100%;
    margin:10px 0;
    padding:12px;
    border-radius:12px;
    border:1px solid #cbd5e1;
}
button {
    background:#0b2c6a;
    color:#fff;
    padding:12px;
    border:none;
    border-radius:12px;
    width:100%;
    cursor:pointer;
    font-weight:800;
}
.error {
    color:#b91c1c;
    font-size:14px;
    margin-bottom:8px;
}
.tip {
    font-size:12px;
    color:#475569;
    margin-top:10px;
}
</style>
</head>
<body>
<form class="login-box" method="POST">
    <img src="assets/img/logo-2025.png" class="logo" alt="Logo">
    <h2>CSU Maintenance</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Log in</button>
    <div class="tip">Default admin: <b>bobadmin</b> / <b>password</b></div>
</form>
</body>
</html>
