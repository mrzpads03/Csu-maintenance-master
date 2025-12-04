<?php
require_once 'includes/config.php';
require_login();
if (!any_role('admin','lead_maintenance')) exit("Forbidden");

$id = $_GET['id'];
$name = $_GET['name'];
$qty = $_GET['qty'];
$category = $_GET['category'];

$stmt = $pdo->prepare("UPDATE equipments SET name=?, qty=?, category=? WHERE id=?");
$stmt->execute([$name, $qty, $category, $id]);

header("Location: facilities.php");
exit;
