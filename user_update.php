<?php
require_once 'config.php';
require_login();
require_role(['admin']);

if($_SERVER['REQUEST_METHOD']==='POST'){
  $id = $_POST['id'];
  $name = trim($_POST['name']);
  $username = trim($_POST['username']);
  $role = trim($_POST['role']);
  $skills = trim($_POST['skills']);
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';

  if($password && $password !== $confirm){
    die('Passwords do not match.');
  }

  $query = "UPDATE users SET name=?, email=?, role=?, skills=?";
  $params = [$name, $username, $role, $skills];

  if($password){
    $query .= ", password=?";
    $params[] = md5($password);
  }

  $query .= " WHERE id=?";
  $params[] = $id;

  $st = $pdo->prepare($query);
  $st->execute($params);

  header('Location: manage_users.php');
  exit;
}
?>
