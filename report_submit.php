<?php
require_once __DIR__.'/includes/header.php';
require_login();
require_role(['lead_maintenance', 'technician']);

// Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $building    = trim($_POST['building']);
    $floor       = trim($_POST['floor']);
    $room        = trim($_POST['room']);
    $asset       = trim($_POST['asset']);
    $status      = trim($_POST['status']);
    $user_id     = current_user_id();

    if ($title && $description && $status) {
        $stmt = $pdo->prepare("INSERT INTO tasks 
            (title, description, building, floor, room, asset, assigned_to, assigned_by, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $title, $description, $building, $floor, $room, $asset, $user_id, $user_id, $status
        ]);
        $success = true;
    } else {
        $error = "Please complete all required fields.";
    }
}
?>

<style>
body{font-family:'Nunito',sans-serif;background:#F9FAFB;margin:0}
.container{max-width:800px;margin:40px auto;padding:24px;background:#fff;border-radius:12px}
h1{font-size:1.5rem;font-weight:700;margin-bottom:24px;color:#1E293B}
label{font-weight:600;margin-top:12px;display:block;color:#334155}
input[type=text],textarea,select{
  width:100%;padding:10px 12px;margin-top:4px;
  border:1.5px solid #CBD5E1;border-radius:8px;
  font-size:1rem;background:#F8FAFC;
}
button{
  margin-top:20px;padding:12px 28px;background:#1D4ED8;
  color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;
}
button:hover{background:#2563EB}
.success{background:#DCFCE7;color:#166534;padding:12px;border-radius:8px;margin-bottom:16px}
.error{background:#FEE2E2;color:#991B1B;padding:12px;border-radius:8px;margin-bottom:16px}
</style>

<div class="container">
  <h1>Submit Maintenance Report</h1>

  <?php if(!empty($success)): ?>
    <div class="success">✅ Report submitted successfully! It will appear in the admin reports list.</div>
  <?php elseif(!empty($error)): ?>
    <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <label>Task Title*</label>
    <input type="text" name="title" required>

    <label>Description*</label>
    <textarea name="description" rows="4" required></textarea>

    <label>Building</label>
    <input type="text" name="building" placeholder="e.g., Building A">

    <label>Floor</label>
    <input type="text" name="floor" placeholder="e.g., 1">

    <label>Room</label>
    <input type="text" name="room" placeholder="e.g., 101">

    <label>Asset</label>
    <input type="text" name="asset" placeholder="e.g., HVAC Unit">

    <label>Status*</label>
    <select name="status" required>
      <option value="Pending">Pending</option>
      <option value="In Progress">In Progress</option>
      <option value="Needs Verification">Needs Verification</option>
      <option value="Verified">Verified</option>
    </select>

    <button type="submit">Submit Report</button>
  </form>
</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>
