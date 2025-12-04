<?php
require_once 'includes/config.php';
require_login();
if (!any_role('admin','lead_maintenance')) exit("Forbidden");

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM equipments WHERE id=?");
$stmt->execute([$id]);

header("Location: facilities.php");
exit;
