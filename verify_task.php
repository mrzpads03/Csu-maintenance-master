<?php
require_once __DIR__.'/includes/header.php';
require_login();

// Only Lead Maintenance can verify
if (!has_role('lead_maintenance')) {
    http_response_code(403);
    exit("Not allowed");
}

$task_id = $_GET['task_id'] ?? 0;
if (!$task_id) {
    exit("Invalid task");
}

// Check current task status
$stmt = $pdo->prepare("SELECT status FROM tasks WHERE id=?");
$stmt->execute([$task_id]);
$task = $stmt->fetch();

if (!$task) {
    exit("Task not found");
}

$newStatus = null;

// Rules:
// Technician → Completed
// Lead → Completed → Needs Verification → Verified

if ($task['status'] === 'Completed') {

    // Step 1: Lead receives it → Needs Verification
    $newStatus = 'Needs Verification';

    $update = $pdo->prepare("UPDATE tasks 
                             SET status=?, updated_at=NOW() 
                             WHERE id=?");
    $update->execute([$newStatus, $task_id]);

} elseif ($task['status'] === 'Needs Verification') {

    // Step 2: Lead finally verifies it → Verified
    $newStatus = 'Verified';

    $update = $pdo->prepare("UPDATE tasks 
                             SET status=?, 
                                 started_date = NOW(),
                                 updated_at=NOW() 
                             WHERE id=?");
    $update->execute([$newStatus, $task_id]);

} else {
    exit("This task cannot be verified.");
}

// Redirect back where you want
header("Location: lead_dashboard.php?msg=updated");
exit;
