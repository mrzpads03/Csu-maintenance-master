<?php
require_once __DIR__ . '/includes/config.php';
require_login();

if (!isset($_GET['id'])) {
    exit("Invalid request.");
}

$task_id = intval($_GET['id']);

// LOAD TASK DETAILS
$stmt = $pdo->prepare("
    SELECT 
        t.*, 
        u.name AS tech_name,
        v.name AS verified_by_name
    FROM tasks t
    LEFT JOIN users u ON t.assigned_to = u.id
    LEFT JOIN users v ON t.verified_by = v.id
    WHERE t.id = ?
");
$stmt->execute([$task_id]);
$task = $stmt->fetch();

if (!$task) {
    exit("Task not found.");
}

// LOAD REPORTS FOR THIS TASK
$reports = $pdo->prepare("
    SELECT tr.*, u.name AS reporter
    FROM task_reports tr
    LEFT JOIN users u ON tr.user_id = u.id
    WHERE tr.task_id = ?
    ORDER BY tr.created_at DESC
");
$reports->execute([$task_id]);
$report_list = $reports->fetchAll();
?>

<style>
.modal-title {
    font-size: 20px; font-weight: 700; margin-bottom: 10px;
}
.detail-label {
    font-weight: 700; margin-top: 10px;
}
.detail-box {
    background:#f8fafc; padding:10px; border-radius:6px; 
    border:1px solid #e2e8f0; margin-top:4px;
}
.status-badge {
    padding:4px 10px; border-radius:6px; font-size:12px; font-weight:700;
}
.status-Pending { background:#fef3c7; color:#92400e; }
.status-InProgress { background:#dbeafe; color:#1e3a8a; }
.status-NeedsVerification { background:#e0e7ff; color:#4338ca; }
.status-Verified { background:#dcfce7; color:#166534; }
</style>

<div class="modal-title"><?= htmlspecialchars($task['title']) ?></div>

<div>
    <span class="status-badge status-<?= str_replace(' ', '', $task['status']) ?>">
        <?= $task['status'] ?>
    </span>
</div>

<div class="detail-label">Category</div>
<div class="detail-box"><?= $task['category'] ?></div>

<div class="detail-label">Assigned Technician</div>
<div class="detail-box"><?= $task['tech_name'] ?: 'Unassigned' ?></div>

<div class="detail-label">Created At</div>
<div class="detail-box"><?= $task['created_at'] ?></div>

<?php if ($task['started_date']): ?>
<div class="detail-label">Started Date</div>
<div class="detail-box"><?= $task['started_date'] ?></div>
<?php endif; ?>

<?php if ($task['completed_date']): ?>
<div class="detail-label">Completed Date</div>
<div class="detail-box"><?= $task['completed_date'] ?></div>
<?php endif; ?>

<?php if ($task['details']): ?>
<div class="detail-label">Task Details</div>
<div class="detail-box"><?= nl2br(htmlspecialchars($task['details'])) ?></div>
<?php endif; ?>

<!-- ==============================
     REPORT HISTORY
=============================== -->
<h3 style="margin-top:20px;">Reports</h3>

<?php if (empty($report_list)): ?>
    <p>No reports submitted yet.</p>
<?php else: ?>
    <?php foreach($report_list as $r): ?>
        <div class="detail-box">
            <strong><?= htmlspecialchars($r['reporter']) ?></strong><br>
            <small><?= $r['created_at'] ?></small>
            <div style="margin-top:6px;">
                <?= nl2br(htmlspecialchars($r['report_text'])) ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- ==============================
     ADMIN VERIFICATION FORM
=============================== -->
<?php if (has_role('admin') && $task['status'] === 'Needs Verification'): ?>

    <form method="POST" action="reports.php" style="margin-top:20px;">
        <input type="hidden" name="verify_task" value="<?= $task['id'] ?>">

        <label class="detail-label">Verification Notes (optional)</label>
        <textarea name="verification_notes" rows="3" style="width:100%;"></textarea>

        <button class="btn-green" style="margin-top:10px;">Verify Task</button>
    </form>

<?php endif; ?>
