<?php
require_once __DIR__.'/includes/header.php';
require_login();

if (!any_role('technician')) { 
    http_response_code(403); 
    exit('Access denied'); 
}

$u = current_user(); 
$tech_id = $u['id'];

// Fetch dynamic task counts for this technician
$stmt = $pdo->prepare("
    SELECT 
        SUM(status = 'Pending') AS pending,
        SUM(status = 'In Progress') AS inprogress,
        SUM(status = 'Needs Verification') AS needsverification,
        SUM(status = 'Verified') AS verified
    FROM tasks
    WHERE assigned_to = ?
");
$stmt->execute([$tech_id]);
$counts = $stmt->fetch(PDO::FETCH_ASSOC);

// Set counters (fallback to 0)
$pending = $counts['pending'] ?? 0;
$inProgress = $counts['inprogress'] ?? 0;
$needsVerification = $counts['needsverification'] ?? 0;
$verified = $counts['verified'] ?? 0;
?>

<div class="main-content">
    <h2>CSU Facilities & Maintenance - Technician Dashboard</h2>

    <div class="card-container">
        <div class="card">
            <h3>Pending Task</h3>
            <span><?= $pending ?></span>
        </div>
        <div class="card">
            <h3>In Progress</h3>
            <span><?= $inProgress ?></span>
        </div>
        <div class="card">
            <h3>Needs Verification</h3>
            <span><?= $needsVerification ?></span>
        </div>
        <div class="card">
            <h3>Verified</h3>
            <span><?= $verified ?></span>
        </div>
    </div>

    <div class="task-section">
        <?php if ($pending == 0): ?>
            <div class="no-task-box">
                <h3>No Pending Tasks</h3>
                <p>These are the highest priority tasks for all technicians.</p>
            </div>
        <?php endif; ?>

        <a href="technician_tasks.php" class="view-all-btn">View All Tasks</a>
    </div>
</div>

<style>
.main-content { padding: 20px; color: #001f3f; }
.card-container {
    display: flex; gap: 15px; justify-content: space-between;
}
.card {
    background: #fff; border-radius: 12px; padding: 20px;
    text-align: center; width: 23%; box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.card h3 { font-size: 1rem; margin-bottom: 10px; }
.card span { font-size: 2rem; font-weight: bold; color: #001f3f; }
.task-section { margin-top: 30px; text-align: center; }
.no-task-box {
    border: 2px solid #0074D9; border-radius: 12px;
    padding: 25px; margin-bottom: 20px; background: #f8fbff;
}
.view-all-btn {
    display: inline-block; background: #001f3f; color: white;
    padding: 12px 30px; border-radius: 8px; text-decoration: none;
    font-weight: 500;
}
.view-all-btn:hover { background: #003366; }
</style>
