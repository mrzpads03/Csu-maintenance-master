<?php
require_once 'includes/config.php';
require_login();

if (!any_role('admin','lead_maintenance')) exit("Unauthorized");

$id = $_POST['id'];
$name = trim($_POST['name']);
$qty = intval($_POST['qty']);
$category = trim($_POST['category']);

$stmt = $pdo->prepare("UPDATE equipments SET name=?, qty=?, category=? WHERE id=?");
$stmt->execute([$name, $qty, $category, $id]);

echo "OK";
