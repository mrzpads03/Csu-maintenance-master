<?php
require_once __DIR__.'/includes/config.php';
require_login();
require_role(['lead_maintenance']);

$assigned_to = $_POST['assigned_to'];
$building    = $_POST['building'];
$floor       = $_POST['floor'];
$room        = $_POST['room'] ?? '';
$asset       = $_POST['asset'] ?? '';
$title       = $_POST['title'];
$desc        = $_POST['description'];
$me          = current_user_id();

$stmt = $pdo->prepare("
    INSERT INTO tasks (title, description, building, floor, room, asset, assigned_to, assigned_by, status)
    VALUES (?,?,?,?,?,?,?,?, 'Pending')
");
$stmt->execute([
    $title, $desc, $building, $floor, $room, $asset, $assigned_to, $me
]);

header("Location: technicians.php?success=1");
exit;
