<?php
require_once __DIR__.'/includes/header.php';
require_login();
if (!any_role('admin','lead_maintenance')) { http_response_code(403); exit('Access denied'); }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  // Prepare and execute insert for new user
  $ins = $pdo->prepare("INSERT INTO users (name, role, password, username, skills, is_active) VALUES (?, ?, ?, ?, ?, 1)");
  
  // Hash the password for security
  $hashedPassword = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

  // Check password confirmation (you might want to add more validation before inserting)
  if(trim($_POST['password']) !== trim($_POST['confirm_password'])){
    echo '<p style="color:red;">Passwords do not match.</p>';
  } else {
    $ins->execute([
      trim($_POST['name']),
      trim($_POST['role']),
      $hashedPassword,
      trim($_POST['username']),
      trim($_POST['skills']),
    ]);
    header('Location: admin_dashboard.php'); exit;
  }
}
?>

<div class="page-head">
  <img src="assets/img/logo-2025.png" alt="">
  <div>
    <div class="h1">Add New User</div>
    <div style="color:#64748b">Fill out details below</div>
  </div>
</div>

<div class="card section">
  <form method="post" class="grid two">
    <div>
      <label>Name</label>
      <input name="name" required>

      <label style="margin-top:8px">Role</label>
      <input name="role" required>

      <label style="margin-top:8px">Password</label>
      <input type="password" name="password" required>
    </div>

    <div>
      <label>Username</label>
      <input name="username" required>

      <label style="margin-top:8px">Skills</label>
      <input name="skills">

      <label style="margin-top:8px">Confirm Password</label>
      <input type="password" name="confirm_password" required>
    </div>

    <div style="grid-column: span 2; margin-top: 8px; display: flex; gap: 8px;">
      <button class="btn">Save User</button>
      <a class="btn gray" href="admin_dashboard.php">Cancel</a>
    </div>
  </form>
</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>
