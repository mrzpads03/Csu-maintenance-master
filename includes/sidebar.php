<?php 
$u = current_user(); 
$file = basename($_SERVER['PHP_SELF']); 
?>
<aside class="side">
  <div class="brand">
    <img src="assets/img/logo-2025.png" alt="CSU">
    <div>
      <div class="t1">Calasiao State<br>University</div>
      <div class="t2">Facilities & Maintenance</div>
    </div>
  </div>

  <nav class="nav">

    <?php if (has_role('admin')): ?>
      <a href="admin_dashboard.php" class="<?= $file==='admin_dashboard.php'?'active':'' ?>">Dashboard</a>
      <a href="user_new.php" class="<?= $file==='user_new.php'?'active':'' ?>">Add New User</a>
      <a href="facilities.php" class="<?= $file==='facilities.php'?'active':'' ?>">Facilities</a>
      <a href="reports.php" class="<?= $file==='reports.php'?'active':'' ?>">Reports</a>

      <!-- ✅ FIXED LINK BELOW -->
      <a href="manage_users.php" class="<?= $file==='manage_users.php'?'active':'' ?>">Manage Users</a>

    <?php elseif (has_role('lead_maintenance')): ?>
      <a href="lead_dashboard.php" class="<?= $file==='lead_dashboard.php'?'active':'' ?>">Dashboard</a>
      <a href="technicians.php" class="<?= $file==='technicians.php'?'active':'' ?>">Technicians</a>
      <a href="reports.php" class="<?= $file==='reports.php'?'active':'' ?>">Reports</a>

    <?php elseif (has_role('technician')): ?>
      <a href="technician_dashboard.php" class="<?= $file==='technician_dashboard.php'?'active':'' ?>">Dashboard</a>
      <a href="technician_tasks.php" class="<?= $file==='technician_tasks.php'?'active':'' ?>">My Task</a>
    <?php endif; ?>

    <a href="logout.php">Log out</a>
  </nav>

  <div class="small">
   <?= htmlspecialchars($u['name'] ?? '') ?> 
    (<?= htmlspecialchars($u['role'] ?? '') ?>)
  </div>
</aside>
