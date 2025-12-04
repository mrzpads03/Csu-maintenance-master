<?php
require_once __DIR__.'/includes/header.php';
require_login();
require_role(['technician']); // Only technicians allowed

// Logged-in technician ID
$tech_id = $_SESSION['user']['id'];

// Get selected tab (default: pending)
$status = $_GET['status'] ?? 'pending';

// Map tab → database values
$status_map = [
    "pending"           => "Pending",
    "inprogress"        => "In Progress",
    "needsverification" => "Needs Verification",
    "verified"          => "Verified"
];

$db_status = $status_map[$status];

// Fetch tasks assigned to the technician
$stmt = $pdo->prepare("
    SELECT * 
    FROM tasks 
    WHERE assigned_to = ? 
      AND status = ?
    ORDER BY created_at DESC
");

$stmt->execute([$tech_id, $db_status]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Messages for empty tables
$empty_messages = [
    "pending"           => "No Pending Tasks.",
    "inprogress"        => "No In Progress Tasks.",
    "needsverification" => "No Tasks Awaiting Verification.",
    "verified"          => "No Verified Tasks."
];
?>

<div class="main-content">

    <div class="page-header">
        <h2>My Tasks</h2>
        <p>These are the tasks assigned to you.</p>
    </div>

    <div class="task-list-container">
        <h3>Task List</h3>

        <div class="task-tabs">
            <a href="?status=pending" 
               class="<?= $status == 'pending' ? 'active' : '' ?>">Pending</a>

            <a href="?status=inprogress" 
               class="<?= $status == 'inprogress' ? 'active' : '' ?>">In Progress</a>

            <a href="?status=needsverification" 
               class="<?= $status == 'needsverification' ? 'active' : '' ?>">Needs Verification</a>

            <a href="?status=verified" 
               class="<?= $status == 'verified' ? 'active' : '' ?>">Verified</a>
        </div>

        <table class="task-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($tasks)): ?>
                    <tr>
                        <td colspan="5" class="no-task-row">
                            <?= $empty_messages[$status] ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?= htmlspecialchars($task['title']) ?></td>
                            <td><?= date("m/d/Y", strtotime($task['created_at'])) ?></td>
                            <td><?= htmlspecialchars($task['status']) ?></td>
                            <td><?= nl2br(htmlspecialchars($task['description'])) ?></td>
                            <td>
                                <a href="task_view.php?id=<?= $task['id'] ?>" class="view-btn">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>

<style>
.page-header h2 { font-size: 24px; font-weight: 700; }
.task-list-container { background: white; padding: 20px; border-radius: 12px; }

.task-tabs a {
    padding: 10px 20px;
    background: #eee;
    border-radius: 10px;
    margin-right: 5px;
    text-decoration: none;
    color: #333;
}

.task-tabs a.active {
    background: #0d1b4c;
    color: white;
}

.task-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.task-table th, .task-table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

.no-task-row {
    color: #888;
    padding: 25px;
}

.view-btn {
    background: #0d1b4c; padding: 8px 15px; border-radius: 8px;
    color: white; text-decoration: none;
}
</style>

<?php require_once __DIR__.'/includes/footer.php'; ?>
