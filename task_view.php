<?php
require_once __DIR__.'/includes/header.php';
require_login();
if (!any_role('technician')) { http_response_code(403); exit('Access denied'); }

if (!isset($_GET['id'])) { exit("Task ID missing."); }
$task_id = intval($_GET['id']);
$tech_id = current_user_id();

// Fetch task details
$stmt = $pdo->prepare("
    SELECT t.*, 
           u1.name AS tech_name,
           u2.name AS assigned_by_name
    FROM tasks t
    LEFT JOIN users u1 ON u1.id = t.assigned_to
    LEFT JOIN users u2 ON u2.id = t.assigned_by
    WHERE t.id = ? AND t.assigned_to = ?
");
$stmt->execute([$task_id, $tech_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    exit("Task not found or not assigned to you.");
}

// --- SAVE COMPLETION DETAILS ONLY ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_only'])) {

    $details = $_POST['details'] ?? '';

    $save = $pdo->prepare("UPDATE tasks SET details = ? WHERE id = ?");
    $save->execute([$details, $task_id]);

    header("Location: task_view.php?id=".$task_id);
    exit;
}

// --- MARK AS COMPLETED ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_complete'])) {

    $details = $_POST['details'] ?? '';

    $save = $pdo->prepare("
        UPDATE tasks
        SET details = ?, 
            completed_date = CURDATE(),
            status = 'Needs Verification'
        WHERE id = ?
    ");
    $save->execute([$details, $task_id]);

    header("Location: technician_tasks.php?status=needsverification");
    exit;
}
?>

<style>
.task-section { background:white; padding:20px; border-radius:12px; margin-bottom:20px; }
.task-title { font-size:20px; font-weight:700; }
.label { color:#6b7280; }
.input-box { width:100%; padding:12px; border-radius:8px; border:1px solid #ccc; min-height:160px; }
.btn-save { background:#0d1b4c; color:white; padding:10px 20px; border-radius:10px; border:none; }
.btn-delete { background:#ccc; padding:10px 20px; border-radius:10px; }
.btn-complete { background:#0d1b4c; color:white; padding:14px 30px; border-radius:12px; width:100%; font-size:16px; margin-top:20px; }
</style>

<div class="main-content">

    <!-- HEADER -->
    <div class="page-header">
        <h2>Task Details</h2>
        <p>View and complete your assigned task.</p>
    </div>

    <!-- TASK MAIN DETAILS -->
    <div class="task-section">
        <div class="task-title"><?= htmlspecialchars($task['title']) ?></div>
        <div class="label"><?= date("m/d/Y", strtotime($task['created_at'])) ?></div>
        <p><?= nl2br(htmlspecialchars($task['description'])) ?></p>
    </div>

    <!-- TASK INFO SECTION -->
    <div class="task-section">
        <h3>Task Information</h3>
        <p><strong>Location:</strong> 
            <?= htmlspecialchars($task['building']) ?> /
            <?= htmlspecialchars($task['floor']) ?> /
            <?= htmlspecialchars($task['room']) ?>
        </p>

        <p><strong>Asset:</strong> <?= htmlspecialchars($task['asset'] ?? 'N/A') ?></p>

        <p><strong>Assigned by:</strong> <?= htmlspecialchars($task['assigned_by_name']) ?></p>

        <p><strong>Start Date:</strong> 
            <?= $task['started_date'] ? date("m/d/Y", strtotime($task['started_date'])) : "Not started" ?>
        </p>

        <p><strong>Completed Date:</strong> 
            <?= $task['completed_date'] ? date("m/d/Y", strtotime($task['completed_date'])) : "Not completed" ?>
        </p>
    </div>

    <!-- COMPLETION DETAILS SECTION -->
    <div class="task-section">
        <h3>Complete Task</h3>
        <p>Provide details about the work you performed.</p>

        <form method="POST">

            <textarea name="details" class="input-box"><?= htmlspecialchars($task['details']) ?></textarea>

            <br><br>

            <button type="submit" name="save_only" class="btn-save">Save</button>
            <button type="button" class="btn-delete" onclick="history.back()">Cancel</button>

            <button type="submit" name="mark_complete" class="btn-complete">
                Mark as Completed
            </button>

        </form>
    </div>

</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>
