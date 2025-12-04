<?php
require_once __DIR__ . '/includes/header.php';
require_role('lead_maintenance');

// Fetch reports from DB
$stmt = $pdo->query("SELECT t.title, t.status, t.created_at, u.name AS technician 
                     FROM tasks t 
                     LEFT JOIN users u ON u.id = t.assigned_to 
                     ORDER BY t.created_at DESC");
$tasks = $stmt->fetchAll();
?>

<style>
.container {
  max-width: 1100px;
  margin: 24px auto;
  padding: 0 20px;
}
.page-head {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
}
.page-head img {
  height: 40px;
}
.h1 {
  font-size: 1.6rem;
  font-weight: 700;
}
.report-table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
}
.report-table th, .report-table td {
  padding: 12px 10px;
  border-bottom: 1px solid #E5E7EB;
  text-align: left;
}
.report-table th {
  background: #F3F4F6;
  font-weight: 700;
}
.status {
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 0.9rem;
}
.status.Pending { background:#FEF3C7; color:#92400E; }
.status.InProgress { background:#DBEAFE; color:#1E3A8A; }
.status.NeedsVerification { background:#E0E7FF; color:#4338CA; }
.status.Verified { background:#DCFCE7; color:#166534; }
</style>

<div class="container">
  <div class="page-head">
    <img src="assets/img/logo-2025.png" alt="CSU Logo">
    <div>
      <div class="h1">Maintenance Reports</div>
      <div style="color:#64748b;">Reports from technicians on ongoing and verified tasks</div>
    </div>
  </div>

  <table class="report-table">
    <thead>
      <tr>
        <th>Task</th>
        <th>Technician</th>
        <th>Date</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($tasks): ?>
        <?php foreach ($tasks as $task): 
          $cls = str_replace([' ', '-'], '', $task['status']); ?>
          <tr>
            <td><?= htmlspecialchars($task['title']) ?></td>
            <td><?= htmlspecialchars($task['technician'] ?? 'Unassigned') ?></td>
            <td><?= date('Y-m-d', strtotime($task['created_at'])) ?></td>
            <td><span class="status <?= $cls ?>"><?= htmlspecialchars($task['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="4" style="text-align:center;color:#64748b;">No reports available</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
