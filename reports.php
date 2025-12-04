<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/config.php';
require_login();

// ===============================
// ACCESS CONTROL
// ===============================
$is_admin = has_role('admin');
$is_lead  = has_role('lead_maintenance');

if (!$is_admin && !$is_lead) {
    http_response_code(403);
    exit("Access denied");
}

// ===============================
// FILTER HANDLING
// ===============================
$category = $_GET['category'] ?? '';
$status   = $_GET['status'] ?? '';
$range    = $_GET['date_range'] ?? '';
$from     = $_GET['from'] ?? '';
$to       = $_GET['to'] ?? '';

$where = [];
$params = [];

// Category
if ($category !== '') {
    $where[] = "t.category = ?";
    $params[] = $category;
}

// Status
if ($status !== '') {
    $where[] = "t.status = ?";
    $params[] = $status;
}

// Date range
if ($range !== '') {
    switch ($range) {
        case 'today':
            $where[] = "DATE(t.created_at) = CURDATE()";
            break;

        case 'this_week':
            $where[] = "YEARWEEK(t.created_at, 1) = YEARWEEK(CURDATE(), 1)";
            break;

        case 'this_month':
            $where[] = "MONTH(t.created_at) = MONTH(CURDATE()) AND YEAR(t.created_at) = YEAR(CURDATE())";
            break;

        case 'last_month':
            $where[] = "MONTH(t.created_at) = MONTH(CURDATE() - INTERVAL 1 MONTH)
                        AND YEAR(t.created_at) = YEAR(CURDATE() - INTERVAL 1 MONTH)";
            break;

        case 'last_3_months':
            $where[] = "t.created_at >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)";
            break;

        case 'custom':
            if ($from !== '' && $to !== '') {
                $where[] = "DATE(t.created_at) BETWEEN ? AND ?";
                $params[] = $from;
                $params[] = $to;
            }
            break;
    }
}

$whereSQL = count($where) ? ("WHERE " . implode(" AND ", $where)) : "";

// ======================================================
// MAINTENANCE REPORT
// ======================================================
$maintenance_sql = "
    SELECT 
        t.id, t.title, t.category, t.status, t.description, 
        t.created_at, u.name AS technician
    FROM tasks t
    LEFT JOIN users u ON t.assigned_to = u.id
    LEFT JOIN task_reports r ON r.task_id = t.id
    LEFT JOIN users rep ON rep.id = r.user_id
    $whereSQL
    " . ($is_admin ? "" : "AND rep.role = 'lead_maintenance'") . "
    GROUP BY t.id
    ORDER BY t.created_at DESC
";

$maintenance_stmt = $pdo->prepare($maintenance_sql);
$maintenance_stmt->execute($params);
$maintenanceReports = $maintenance_stmt->fetchAll();

// ======================================================
// TECHNICIAN REPORT (Admin ONLY)
// ======================================================
$technician_sql = "
    SELECT 
        t.id, t.title, t.category, t.status, t.description,
        t.created_at, u.name AS technician
    FROM tasks t
    LEFT JOIN users u ON t.assigned_to = u.id
    LEFT JOIN task_reports r ON r.task_id = t.id
    LEFT JOIN users rep ON rep.id = r.user_id
    $whereSQL
    " . ($is_admin ? "" : "AND 1=0") . "
    GROUP BY t.id
    ORDER BY t.created_at DESC
";

$tech_stmt = $pdo->prepare($technician_sql);
$tech_stmt->execute($params);
$technicianReports = $tech_stmt->fetchAll();
?>

<style>
/* =============================
   GLOBAL LAYOUT
============================= */
.container {
    padding: 20px 30px;
}

/* =============================
   CARD DESIGN
============================= */
.card {
    background: #ffffff;
    padding: 22px;
    margin-bottom: 22px;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.05);
}

h2, h3 {
    font-weight: 600;
    color: #1e293b;
}

.subtext {
    color: #64748b;
    font-size: 14px;
}

/* =============================
   FILTER FORM LAYOUT
============================= */
.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 32px;
    align-items: flex-end;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.filter-input {
    padding: 10px 14px;
    width: 240px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    background: #fff;
}

.btn-blue {
    background: #0f172a;
    padding: 10px 26px;
    border-radius: 8px;
    color: white;
    font-size: 14px;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

.btn-blue:hover {
    background: #1e293b;
}

/* =============================
   TABLE DESIGN
============================= */
.report-table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
}

.report-table th {
    background: #f8fafc;
    padding: 14px;
    font-weight: 600;
    color: #334155;
    border-bottom: 1px solid #e2e8f0;
}

.report-table td {
    padding: 14px;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}

/* VERIFY BUTTON */
.verify-btn {
    color:#d80000;
    font-weight:bold;
    padding:6px 12px;
    border:1px solid #d80000;
    border-radius:6px;
    text-decoration:none;
    transition:0.2s;
}

.verify-btn:hover {
    background:#d80000;
    color:white;
}
</style>

<div class="container">

    <!-- HEADER -->
    <div class="card">
        <h2 style="margin:0;">Task Reports</h2>
        <p class="subtext">Calasiao State University • Facilities and Maintenance</p>
    </div>

    <!-- FILTERS -->
    <div class="card">
        <h3>Report Filters</h3>

        <form method="GET">
            <div class="filter-row">

                <div class="filter-group">
                    <label>Category</label>
                    <select name="category" class="filter-input">
                        <option value="">All Categories</option>
                        <option value="Maintenance" <?= $category==="Maintenance"?"selected":"" ?>>Maintenance</option>
                        <option value="Technician"  <?= $category==="Technician" ?"selected":"" ?>>Technician</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Status</label>
                    <select name="status" class="filter-input">
                        <option value="">All Status</option>
                        <option <?= $status==="Pending"?"selected":"" ?>>Pending</option>
                        <option <?= $status==="In Progress"?"selected":"" ?>>In Progress</option>
                        <option <?= $status==="Needs Verification"?"selected":"" ?>>Needs Verification</option>
                        <option <?= $status==="Verified"?"selected":"" ?>>Verified</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Date Range</label>
                    <select name="date_range" onchange="toggleCustomDates(this.value)" class="filter-input">
                        <option value="">All</option>
                        <option value="today" <?= $range==="today"?"selected":"" ?>>Today</option>
                        <option value="this_week" <?= $range==="this_week"?"selected":"" ?>>This Week</option>
                        <option value="this_month" <?= $range==="this_month"?"selected":"" ?>>This Month</option>
                        <option value="last_month" <?= $range==="last_month"?"selected":"" ?>>Last Month</option>
                        <option value="last_3_months" <?= $range==="last_3_months"?"selected":"" ?>>Last 3 Months</option>
                        <option value="custom" <?= $range==="custom"?"selected":"" ?>>Custom</option>
                    </select>
                </div>

                <div class="filter-group" id="customDates" style="display:<?= $range==="custom"?"block":"none" ?>;">
                    <label>From</label>
                    <input type="date" name="from" value="<?= $from ?>" class="filter-input">
                </div>

                <div class="filter-group" id="customDates2" style="display:<?= $range==="custom"?"block":"none" ?>;">
                    <label>To</label>
                    <input type="date" name="to" value="<?= $to ?>" class="filter-input">
                </div>

                <button class="btn-blue">Generate Report</button>

            </div>
        </form>
    </div>

    <!-- MAINTENANCE REPORT -->
    <div class="card">
        <h3>Maintenance Report</h3>

        <?php if (empty($maintenanceReports)): ?>
            <p>No maintenance reports found.</p>
        <?php else: ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Category</th>
                    <th>Technician</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Description</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($maintenanceReports as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['title']) ?></td>
                    <td><?= $r['category'] ?></td>
                    <td><?= $r['technician'] ?: "—" ?></td>
                    <td><?= $r['created_at'] ?></td>

                    <td>
                        <?php if ($is_lead && $r['status'] === 'Needs Verification'): ?>
                            <a href="verify_task.php?task_id=<?= $r['id'] ?>" class="verify-btn">Verify</a>
                        <?php elseif ($r['status'] === 'Verified'): ?>
                            <span style="color:green; font-weight:bold;">Verified</span>
                        <?php else: ?>
                            <?= $r['status'] ?>
                        <?php endif; ?>
                    </td>

                    <td><?= nl2br(htmlspecialchars($r['description'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <!-- TECHNICIAN REPORT -->
    <?php if ($is_admin): ?>
    <div class="card">
        <h3>Technician Report</h3>

        <?php if (empty($technicianReports)): ?>
            <p>No technician reports found.</p>
        <?php else: ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Category</th>
                    <th>Technician</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Description</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($technicianReports as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['title']) ?></td>
                    <td><?= $r['category'] ?></td>
                    <td><?= $r['technician'] ?: "—" ?></td>
                    <td><?= $r['created_at'] ?></td>
                    <td><?= $r['status'] ?></td>
                    <td><?= nl2br(htmlspecialchars($r['description'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>

<script>
function toggleCustomDates(val) {
    const show = (val === 'custom');
    document.getElementById("customDates").style.display = show ? "block" : "none";
    document.getElementById("customDates2").style.display = show ? "block" : "none";
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
