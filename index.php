<?php
require_once __DIR__.'/config.php';
if (current_user()) {
    if (has_role('admin')) { header('Location: admin_dashboard.php'); exit; }
    if (has_role('lead_maintenance')) { header('Location: maintenance_dashboard.php'); exit; }
    header('Location: technician_dashboard.php'); exit;
}
header('Location: login.php'); exit;
