<?php
require_once __DIR__.'/includes/header.php';
require_login();

if (!any_role('admin','lead_maintenance')) { 
    http_response_code(403);
    exit('Access denied');
}

/* ------------------------------
   FETCH ROOMS
------------------------------ */
$roomsStmt = $pdo->query("
    SELECT * 
    FROM rooms 
    ORDER BY 
        CASE floor
            WHEN '1st' THEN 1
            WHEN '2nd' THEN 2
            WHEN '3rd' THEN 3
            WHEN '4th' THEN 4
            ELSE 99
        END,
        building, room_name
");
$rooms = $roomsStmt->fetchAll();

/* ------------------------------
   FETCH EQUIPMENT PER ROOM
------------------------------ */
$equipStmt = $pdo->query("SELECT * FROM equipments ORDER BY room_id");
$equipments = [];

foreach ($equipStmt as $eq) {
    $equipments[$eq['room_id']][] = $eq;
}

/* ------------------------------
   GROUP BY FLOOR → BUILDING → ROOMS
------------------------------ */
$grouped = [];

foreach ($rooms as $r) {
    $grouped[$r['floor']][$r['building']][] = $r;
}

$floors = array_keys($grouped);
?>

<style>
body, input, button { font-family: Nunito, sans-serif; }

/* PAGE HEAD */
.page-head { 
    padding: 24px 30px 16px; 
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.page-head .h1 { font-size: 1.6rem; font-weight: 800; }

/* SEARCH BAR */
.searchbar {
    padding: 10px 14px;
    width: 260px;
    border: 2px solid #cbd5e1;
    border-radius: 8px;
    font-size: 1rem;
}

/* FLOOR BOXES */
.floor-box-container {
    display: flex;
    gap: 15px;
    margin: 20px 0;
}

.floor-box {
    flex: 1;
    padding: 20px;
    background: #0b1e4d;
    color: white;
    border-radius: 10px;
    text-align: center;
    font-weight: 800;
    cursor: pointer;
    transition: 0.2s;
    border: 3px solid transparent;
}

.floor-box:hover {
    background: #112b6c;
    border-color: #1e3a8a;
}

/* FLOOR SECTIONS */
.floor-section {
    display: none;
    margin-top: 20px;
    padding: 20px;
    background: #f1f5f9;
    border-radius: 10px;
}

.floor-title {
    font-size: 1.4rem;
    font-weight: 800;
    margin-bottom: 10px;
}

.building-title {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 18px 0 8px;
    color: #334155;
}

/* ROOM CARD */
.room {
    padding: 14px 18px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 16px;
}

.room-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.room-name {
    font-weight: 800;
    font-size: 1.1rem;
}

/* EQUIPMENT LIST */
.equip-item {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
}

.btn {
    padding: 6px 14px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    border: none;
}

.btn-add { background:#2563eb; color:white; }
.btn-edit { background:#f59e0b; color:white; }
.btn-del { background:#ef4444; color:white; }
</style>

<!-- PAGE HEADER -->
<div class="page-head">
  <div>
      <div class="h1">Facilities Overview</div>
      <div class="subtext">Click a floor to view buildings, rooms, and equipment.</div>
  </div>

  <!-- SEARCH BAR -->
  <input type="text" id="searchInput" class="searchbar" placeholder="Search room or equipment...">
</div>

<!-- FLOOR BOXES -->
<div class="floor-box-container">
    <?php foreach ($floors as $floor): ?>
        <div class="floor-box" onclick="toggleFloor('floor_<?= md5($floor) ?>')">
            <?= htmlspecialchars($floor) ?> Floor
        </div>
    <?php endforeach; ?>
</div>

<!-- FLOOR CONTENT SECTIONS -->
<?php foreach ($grouped as $floor => $buildings): ?>
<div id="floor_<?= md5($floor) ?>" class="floor-section">

    <h2 class="floor-title"><?= htmlspecialchars($floor) ?> Floor</h2>

    <?php foreach ($buildings as $building => $roomsList): ?>
        <div class="building-title"><?= htmlspecialchars($building) ?></div>

        <?php foreach ($roomsList as $room): ?>
            <div class="room search-item">
                <div class="room-header">
                    <div>
                        <span class="room-name"><?= htmlspecialchars($room['room_name']) ?></span>
                        <span style="color:#64748b">(<?= htmlspecialchars($room['purpose']) ?>)</span>
                    </div>

                    <button class="btn btn-add" onclick="addEquip(<?= $room['id'] ?>)">Add</button>
                </div>

                <ul style="margin-left:20px;">
                    <?php if (!empty($equipments[$room['id']])): ?>
                        <?php foreach ($equipments[$room['id']] as $eq): ?>
                            <li class="equip-item search-item">
                                <?= htmlspecialchars($eq['name']) ?> (x<?= $eq['qty'] ?>) - <?= htmlspecialchars($eq['category']) ?>
                                <div>
                                    <button class="btn btn-edit" onclick="editEquip(<?= $eq['id'] ?>)">Edit</button>
                                    <button class="btn btn-del" onclick="delEquip(<?= $eq['id'] ?>)">Delete</button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><em>No equipment yet.</em></li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endforeach; ?>

    <?php endforeach; ?>
</div>
<?php endforeach; ?>

<!-- JAVASCRIPT -->
<script>
function toggleFloor(id) {
    document.querySelectorAll('.floor-section').forEach(sec => {
        if (sec.id !== id) {
            sec.style.display = 'none';
        }
    });

    const section = document.getElementById(id);
    section.style.display = (section.style.display === 'block') ? 'none' : 'block';
}

/* SEARCH FUNCTION */
document.getElementById("searchInput").addEventListener("keyup", function () {
    const filter = this.value.toLowerCase();
    const items = document.querySelectorAll(".search-item");

    items.forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(filter) ? "" : "none";
    });
});

function addEquip(room_id) {
    const name = prompt("Equipment Name:");
    if (!name) return;

    const qty = prompt("Quantity:", 1);
    if (!qty) return;

    const category = prompt("Category:");
    if (!category) return;

    window.location = `equipment_add.php?room_id=${room_id}&name=${encodeURIComponent(name)}&qty=${qty}&category=${encodeURIComponent(category)}`;
}

function editEquip(id) {
    const name = prompt("New name:");
    if (!name) return;

    const qty = prompt("New quantity:");
    if (!qty) return;

    const category = prompt("New category:");
    if (!category) return;

    window.location = `equipment_edit.php?id=${id}&name=${encodeURIComponent(name)}&qty=${qty}&category=${encodeURIComponent(category)}`;
}

function delEquip(id) {
    if (confirm("Delete this equipment?")) {
        window.location = `equipment_delete.php?id=${id}`;
    }
}
</script>

<?php require_once __DIR__.'/includes/footer.php'; ?>
