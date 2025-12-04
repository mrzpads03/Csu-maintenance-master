<?php
require_once __DIR__ . '/includes/config.php';
require_login();
require_role(['admin']); // Only admin can delete users

// Validate ID
$id = $_GET['id'] ?? '';
if (!$id || !is_numeric($id)) {
    exit("Invalid user ID.");
}

// Prevent admin from deleting themselves (optional but recommended)
if ($id == current_user_id()) {
    exit("You cannot delete your own account.");
}

// Delete user
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

// Redirect back to manage users
header("Location: manage_users.php?deleted=1");
exit;
