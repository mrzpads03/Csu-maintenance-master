<?php
require_once __DIR__.'/includes/header.php';
require_login();

if (!any_role('lead_maintenance')) { 
    http_response_code(403);
    exit('Access denied');
}

$me = current_user_id();

/* ------------------------------
   COUNT TASKS BY STATUS
------------------------------ */
$countQuery = $pdo->query("
    SELECT status, COUNT(*) AS c
    FROM tasks
    GROUP BY status
");

$counts = [
    'Pending' => 0,
    'In Progress' => 0,
    'Needs Verification' => 0,
    'Verified' => 0
];

foreach ($countQuery as $row) {
    $counts[$row['status']] = (int)$row['c'];
}

/* ------------------------------
   RECENT ACTIVITY
------------------------------ */
$rows = $pdo->prepare("
    SELECT t.*, u.name AS tech
    FROM tasks t
    LEFT JOIN users u ON u.id = t.assigned_to
    ORDER BY t.created_at DESC
    LIMIT 20
");
$rows->execute([]);
$data = $rows->fetchAll();
?>

<style>
/* ------------------------------
   STATUS GRID
------------------------------ */
.status-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-top: 20px;
}

.status-box {
    background: #fff;
    border-radius: 14px;
    padding: 32px 0;
    text-align: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.status-title {
    font-size: 15px;
    color: #000000ff; /* darker so it's readable */
    font-weight: 900;     /* ← BOLD */
    margin-bottom: 10px;
}


.status-number {
    font-size: 46px;
    font-weight: 900;
    color: #0f172a;
}

/* ------------------------------
   RECENT ACTIVITY SECTION
------------------------------ */
.activity-card {
    background: #fff;
    padding: 28px;
    border-radius: 18px;
    margin-top: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.activity-header h2 {
    font-size: 24px;
    font-weight: 900;
    margin-bottom: 5px;
}

.activity-header p {
    color: #6b7280;
    font-size: 15px;
    margin-bottom: 20px;
}

/* ------------------------------
   TASK CARDS
------------------------------ */
.activity-item {
    background: #fff;
    padding: 22px;
    border: 2px solid #e5e7eb;
    border-radius: 14px;
    margin-bottom: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Make PENDING tasks bold */
.activity-item.pending .activity-title {
    font-weight: 900;
    font-size: 20px;
}

.activity-title {
    font-size: 18px;
    font-weight: 700;
}

.activity-sub {
    font-size: 14px;
    color: #555;
    margin-top: 4px;
}

/* ------------------------------
   STATUS PILL COLORS
------------------------------ */
.activity-status {
    border: 2px solid #d1d5db;
    padding: 6px 18px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    white-space: nowrap;
}

.status-pending {
    border-color: #9ca3af;
}

.status-in-progress {
    border-color: #60a5fa;
}

.status-needs-verification {
    border-color: #f59e0b;
}

.status-verified {
    border-color: #22c55e;
}
</style>


<!-- PAGE HEADER -->
<div class="page-head">
    <img src="assets/img/logo-2025.png" alt="">
    <div>
        <div class="h1">Lead Maintenance — Overview</div>
        <div style="color:#64748b">Assign, track, and verify technician work</div>
    </div>
    <div style="margin-left:auto">
        <a class="btn" href="task_new.php">+ Assign Task</a>
    </div>
</div>

<!-- STATUS BOXES -->
<div class="card section">
    <div class="status-grid">

        <div class="status-box">
            <div class="status-title">Pending Task</div>
            <div class="status-number"><?= $counts['Pending'] ?></div>
        </div>

        <div class="status-box">
            <div class="status-title">In Progress</div>
            <div class="status-number"><?= $counts['In Progress'] ?></div>
        </div>

        <div class="status-box">
            <div class="status-title">Needs Verification</div>
            <div class="status-number"><?= $counts['Needs Verification'] ?></div>
        </div>

        <div class="status-box">
            <div class="status-title">Verified</div>
            <div class="status-number"><?= $counts['Verified'] ?></div>
        </div>

    </div>
</div>

<!-- RECENT ACTIVITY -->
<div class="activity-card">

    <div class="activity-header">
        <h2>Recent Activity</h2>
        <p>These are the highest priority tasks for all technicians.</p>
    </div>

    <?php foreach ($data as $r): ?>
    <div class="activity-item <?= $r['status'] === 'Pending' ? 'pending' : '' ?>">

        <div>
            <div class="activity-title"><?= htmlspecialchars($r['title']) ?></div>
            <div class="activity-sub">
                Assigned to: <?= htmlspecialchars($r['tech'] ?: 'Unassigned') ?>
            </div>
        </div>

        <div class="activity-status status-<?= strtolower(str_replace(' ', '-', $r['status'])) ?>">
            <?= htmlspecialchars($r['status']) ?>
        </div>

    </div>
    <?php endforeach; ?>

    <?php if (!$data): ?>
        <div class="activity-item">No tasks yet.</div>
    <?php endif; ?>

</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>
