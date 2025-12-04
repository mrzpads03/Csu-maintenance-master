<?php
require_once __DIR__ . '/includes/header.php';
require_login();

// Only admin and lead_maintenance can access
if (!any_role('admin', 'lead_maintenance')) {
    http_response_code(403);
    exit('Access denied');
}

// Get filters from GET
$status = $_GET['status'] ?? '';
$period = $_GET['period'] ?? '';

// Helper function for period filter
function wherePeriod($p){
    if ($p === 'week') return "YEARWEEK(t.created_at)=YEARWEEK(CURDATE())";
    if ($p === 'month') return "YEAR(t.created_at)=YEAR(CURDATE()) AND MONTH(t.created_at)=MONTH(CURDATE())";
    if ($p === 'semester') return "YEAR(t.created_at)=YEAR(CURDATE())";
    return "";
}

// Build WHERE conditions
$conds = [];
$params = [];

if ($status) {
    $conds[] = "t.status = ?";
    $params[] = $status;
}
if ($pp = wherePeriod($period)) {
    $conds[] = $pp;
}

$where = $conds ? 'WHERE ' . implode(' AND ', $conds) : '';

// Prepare labels for chart
$labels = ['Pending', 'In Progress', 'Needs Verification', 'Verified'];
$counts = array_fill_keys($labels, 0);

// Fetch pie chart data
$pie = $pdo->prepare("SELECT t.status, COUNT(*) c FROM tasks t $where GROUP BY t.status");
$pie->execute($params);
foreach ($pie->fetchAll() as $r) {
    if (isset($counts[$r['status']])) $counts[$r['status']] = (int)$r['c'];
}

// Fetch bar chart data
$bar = $pdo->prepare("
    SELECT COALESCE(u.name,'Unassigned') n, COUNT(*) c
    FROM tasks t 
    LEFT JOIN users u ON u.id = t.assigned_to
    $where
    GROUP BY t.assigned_to
    ORDER BY c DESC
    LIMIT 6
");
$bar->execute($params);

$bL = [];
$bV = [];
foreach ($bar as $r) {
    $bL[] = $r['n'];
    $bV[] = (int)$r['c'];
}
?>

<!-- === INLINE FIX FOR PIE CHART (Fits Screen) === -->
<style>
.pie-container {
    width: 100%;
    height: 350px;        /* Adjust height here */
    position: relative;
}
.pie-container canvas {
    width: 100% !important;
    height: 100% !important;
}
</style>

<div class="page-head">
    <img src="assets/img/logo-2025.png" alt="">
    <div>
        <div class="h1">CSU Facilities & Maintenance — Admin Dashboard</div>
        <div style="color:#64748b">Real-time overview of tasks & performance</div>
    </div>
    <div style="margin-left:auto">
        <form method="get" style="display:flex;gap:8px">
            <select name="status">
                <option value="">All Status</option>
                <?php foreach ($labels as $s): ?>
                    <option value="<?= htmlspecialchars($s) ?>" <?= $status === $s ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="period">
                <option value="">All Time</option>
                <option value="week" <?= $period === 'week' ? 'selected' : '' ?>>This Week</option>
                <option value="month" <?= $period === 'month' ? 'selected' : '' ?>>This Month</option>
                <option value="semester" <?= $period === 'semester' ? 'selected' : '' ?>>This Semester</option>
            </select>
            <button class="btn">Filter</button>
            <a class="btn" href="task_new.php">+ Assign new User</a>
        </form>
    </div>
</div>

<div class="grid two">
    
    <!-- PIE CHART CARD -->
    <div class="card section">
        <h3>Tasks by Status</h3>

        <!-- FIX: Responsive Container -->
        <div class="pie-container">
            <canvas id="pie"></canvas>
        </div>
    </div>

    <!-- BAR CHART CARD -->
    <div class="card section">
        <h3>Top Technicians (by task count)</h3>
        <canvas id="bar"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// PIE CHART — FIXED VERSION
new Chart(document.getElementById('pie'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_keys($counts)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($counts)) ?>,
            backgroundColor: ['#facc15', '#60a5fa', '#fb923c', '#22c55e']
        }]
    },
    options: {
        maintainAspectRatio: false,  // IMPORTANT FIX
        responsive: true
    }
});

// BAR CHART — unchanged
new Chart(document.getElementById('bar'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($bL) ?>,
        datasets: [{
            label: 'Tasks',
            data: <?= json_encode($bV) ?>,
            backgroundColor: '#93c5fd',
            borderRadius: 8
        }]
    },
    options: {
        plugins: {legend: {display: false}},
        scales: {y: {beginAtZero: true, ticks: {stepSize: 1}}}
    }
});
</script>

<?php require_once __DIR__.'/includes/footer.php'; ?>
