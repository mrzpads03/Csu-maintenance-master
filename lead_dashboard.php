<?php
require_once __DIR__.'/includes/header.php';
require_login();
require_role(['lead_maintenance']);

$me = current_user_id();

// Count per status
$counts = $pdo->query("
    SELECT 
        SUM(status='Pending') AS pending,
        SUM(status='In Progress') AS in_progress,
        SUM(status='Needs Verification') AS needs_verification,
        SUM(status='Verified') AS verified
    FROM tasks
")->fetch();

// Recent tasks
$stmt = $pdo->prepare("
    SELECT t.*, u.name AS tech
    FROM tasks t
    LEFT JOIN users u ON u.id=t.assigned_to
    ORDER BY t.created_at DESC
    LIMIT 10
");
$stmt->execute();
$recent = $stmt->fetchAll();
?>

<div class="page-head">
  <img src="assets/img/logo-2025.png" alt="">
  <div>
    <div class="h1">CSU Facilities & Maintenance - Maintenance Dashboard</div>
    <div style="color:#64748b">Central view of technician tasks and workload</div>
  </div>
  <a class="btn" href="assign_task.php">+ Assign Task</a>
</div>

<div class="card section" style="display:flex; gap:20px; text-align:center;">
  <div class="stat-box">
      <h2><?= $counts['pending'] ?></h2>
      <span>Pending Task</span>
  </div>
  <div class="stat-box">
      <h2><?= $counts['in_progress'] ?></h2>
      <span>In Progress</span>
  </div>
  <div class="stat-box">
      <h2><?= $counts['needs_verification'] ?></h2>
      <span>Needs Verification</span>
  </div>
  <div class="stat-box">
      <h2><?= $counts['verified'] ?></h2>
      <span>Verified</span>
  </div>
</div>

<div class="card section" style="margin-top:20px;">
  <h3>Recent Activity</h3>
  <p style="color:#666;">These are the latest maintenance tasks performed by technicians.</p>

  <?php foreach ($recent as $r): ?>
    <div class="list-item" style="display:flex; justify-content:space-between; align-items:center;">
    
    <div>
        <strong><?= htmlspecialchars($r['title']) ?></strong><br>
        <small>Assigned to: <?= $r['tech'] ?: "Unassigned" ?></small>
    </div>

    <div style="display:flex; align-items:center; gap:10px;">
        <span class="badge"><?= $r['status'] ?></span>

        <?php if ($r['status'] === 'Completed'): ?>
            <a class="btn-small" href="verify_task.php?id=<?= $r['id'] ?>">Verify</a>

        <?php elseif ($r['status'] === 'Needs Verification'): ?>
            <a class="btn-small" href="verify_task.php?id=<?= $r['id'] ?>">Approve</a>
        <?php endif; ?>
    </div>
</div>

  <?php endforeach; ?>

  <?php if (!$recent): ?>
      <p>No tasks found.</p>
  <?php endif; ?>
</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>
