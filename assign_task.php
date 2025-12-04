<?php
require_once __DIR__.'/includes/header.php';
require_login();
require_role(['lead_maintenance']);

$techList = $pdo->query("SELECT id, name FROM users WHERE role='technician' ORDER BY name")->fetchAll();
$selectedTech = $_GET['tech'] ?? '';
?>

<div class="page-head">
  <img src="assets/img/logo-2025.png">
  <div>
    <div class="h1">Assign New Task</div>
    <div style="color:#64748b">Fill out the details to assign a new maintenance task.</div>
  </div>
</div>

<div class="card section">
  <form method="post" action="assign_task_save.php" class="grid" style="gap:16px;">

    <div>
      <label>Assign Technician</label>
      <select name="assigned_to" required>
        <option value="">Select a Technician</option>
        <?php foreach ($techList as $t): ?>
            <option value="<?= $t['id'] ?>" <?= $selectedTech==$t['id']?'selected':'' ?>>
                <?= htmlspecialchars($t['name']) ?>
            </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label>Building</label>
      <select name="building" required>
        <option value="">Select building</option>
        <option>Building 1</option>
        <option>Building 2</option>
      </select>
    </div>

    <div>
      <label>Floor</label>
      <select name="floor" required>
        <option value="">Select floor</option>
        <option>floor 1</option>
        <option>floor 2</option>
        <option>floor 3</option>
        <option>floor 4</option>
      </select>
    </div>

    <div>
      <label>Room / Location</label>
      <input type="text" name="room" placeholder="Enter room">
    </div>

    <div>
      <label>Asset</label>
      <input type="text" name="asset" placeholder="Enter asset">
    </div>

    <div class="full">
      <label>Issue / Task Title</label>
      <input type="text" name="title" required placeholder="e.g. Leaky faucet in restroom">
    </div>

    <div class="full">
      <label>Description</label>
      <textarea name="description" rows="5" required></textarea>
    </div>

    <div class="full" style="text-align:right;">
      <a href="technicians.php" class="btn gray">Cancel</a>
      <button class="btn blue" type="submit">Assign Task</button>
    </div>

  </form>
</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>
