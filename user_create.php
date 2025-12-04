<?php
require_once __DIR__ . '/includes/config.php';
require_login();
require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);   // username
    $role     = trim($_POST['role']);
    $skills   = trim($_POST['skills']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Basic validation
    if ($password !== $confirm) {
        die("Passwords do not match.");
    }

    // Check if email already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->fetch()) {
        die("A user with this email/username already exists.");
    }

    // Insert new user
    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, role, skills)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $email,
        md5($password),
        $role,
        $skills
    ]);

    header("Location: manage_users.php?added=1");
    exit;
}
?>
