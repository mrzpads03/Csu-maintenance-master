<?php
require_once 'includes/config.php';
require_login();
if (!any_role('admin','lead_maintenance')) exit("Forbidden");

$room_id = $_GET['room_id'];
$name = $_GET['name'];
$qty = $_GET['qty'];
$cat = $_GET['category'];

$stmt = $pdo->prepare("INSERT INTO equipments (room_id, name, qty, category) VALUES (?, ?, ?, ?)");
$stmt->execute([$room_id, $name, $qty, $cat]);

header("Location: facilities.php");
exit;
