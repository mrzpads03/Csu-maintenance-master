<?php
require_once __DIR__.'/includes/header.php';
require_login();
require_role(['admin']); // Only admin can access this page

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT id, name, username, role, skills FROM users WHERE 1";

if ($q !== '') {
    $sql .= " AND (name LIKE :q OR username LIKE :q OR skills LIKE :q)";
    $params[':q'] = "%$q%";
}

$sql .= " ORDER BY role='admin' DESC, role='lead_maintenance' DESC, name ASC";
$st = $pdo->prepare($sql);
$st->execute($params);
$users = $st->fetchAll();
?>

<!-- PAGE HEADER -->
<div class="page-header card">

    <div class="header-title">
        <img src="assets/img/logo-2025.png" alt="Logo" class="header-logo">

        <div class="header-text">
            <h1>Manage Users</h1>
            <p>Calasiao State University • Facilities & Maintenance</p>
        </div>
    </div>

    <form method="get" class="header-search">
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search name, username, or skill…">
        <button class="btn gray">Search</button>
    </form>

</div>

<!-- USERS GRID -->
<div class="users-grid">
<?php foreach ($users as $u): ?>
    <div class="user-card">

        <div class="user-info">
            <img src="assets/img/avatar.png" class="avatar" alt="User Avatar">

            <div class="user-details">
                <div class="user-name"><?= htmlspecialchars($u['name']) ?></div>

                <div class="info-line"><strong>ID:</strong> <?= $u['id'] ?></div>
                <div class="info-line"><strong>Username:</strong> <?= htmlspecialchars($u['username']) ?></div>
                <div class="info-line"><strong>Role:</strong> <?= htmlspecialchars(ucwords(str_replace('_',' ', $u['role']))) ?></div>
                <div class="info-line"><strong>Skills:</strong> <?= htmlspecialchars($u['skills']) ?></div>
            </div>
        </div>

        <div class="user-actions">
            <button class="btn blue edit-btn"
                data-id="<?= $u['id'] ?>"
                data-name="<?= htmlspecialchars($u['name']) ?>"
                data-username="<?= htmlspecialchars($u['username']) ?>"
                data-role="<?= htmlspecialchars($u['role']) ?>"
                data-skills="<?= htmlspecialchars($u['skills']) ?>"
            >Edit</button>

            <a class="btn gray" href="user_delete.php?id=<?= $u['id'] ?>" onclick="return confirm('Delete this user?')">
                Delete
            </a>
        </div>

    </div>
<?php endforeach; ?>

<?php if (!$users): ?>
    <div class="no-users">No users found.</div>
<?php endif; ?>
</div>

<!-- ------------- EDIT MODAL ------------- -->
<div id="editModal" class="modal">
    <div class="modal-content edit-box">

        <h2 class="modal-title">Edit User</h2>

        <form method="post" action="user_update.php">

            <div class="modal-grid">

                <div class="form-group">
                    <label>ID</label>
                    <input type="text" id="userIdDisplay" disabled>
                    <input type="hidden" name="id" id="userId">
                </div>

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" id="userName" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" id="userUsername" required>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" id="userRole" required>
                        <option value="admin">Admin</option>
                        <option value="lead_maintenance">Lead Maintenance</option>
                        <option value="technician">Technician</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Skills</label>
                    <input type="text" name="skills" id="userSkills">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password">
                </div>

                <div class="form-group full-width">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password">
                </div>

            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            </div>

        </form>
    </div>
</div>

<!-- ------------ JAVASCRIPT ------------- -->
<script>
const modal = document.getElementById('editModal');

document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        modal.style.display = 'flex';

        document.getElementById('userId').value = btn.dataset.id;
        document.getElementById('userIdDisplay').value = btn.dataset.id;
        document.getElementById('userName').value = btn.dataset.name;
        document.getElementById('userUsername').value = btn.dataset.username;
        document.getElementById('userRole').value = btn.dataset.role;
        document.getElementById('userSkills').value = btn.dataset.skills;
    });
});

function closeModal() {
    modal.style.display = 'none';
}

window.onclick = e => {
    if (e.target === modal) closeModal();
};
</script>

<!-- ------------- CSS ------------- -->
<style>
/* PAGE HEADER */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px;
    background: white;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 2px 6px rgba(0,0,0,.05);
}

.header-title {
    display: flex;
    align-items: center;
    gap: 18px;
}

.header-logo {
    width: 55px;
    height: 55px;
    border-radius: 50%;
}

.header-text h1 {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
}

.header-text p {
    margin: 0;
    font-size: 14px;
    color: #64748b;
}

.header-search {
    display: flex;
    gap: 10px;
}

.header-search input {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

/* GRID — 3 columns */
.users-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

/* USER CARD */
.user-card {
    background: #fff;
    border: 2px solid #d1d5db;
    padding: 22px;
    border-radius: 22px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.user-info {
    display: flex;
    gap: 20px;
}

.avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
}

.user-name {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 6px;
}

.info-line {
    font-size: 14px;
    margin: 3px 0;
}

.user-actions {
    display: flex;
    gap: 18px;
}

.btn {
    padding: 10px 25px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    border: none;
}

.btn.blue { background: #0b1e4d; color: #fff; }
.btn.gray { background: #c4c4c4; color: #111; }

/* MODAL BACKDROP */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

/* MODAL BOX */
.edit-box {
    width: 750px;
    background: #fff;
    border-radius: 18px;
    padding: 35px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.25);
    animation: fadeIn 0.25s ease-out;
}

.modal-title {
    font-size: 26px;
    font-weight: 900;
    margin-bottom: 20px;
    color: #0b1e4d;
}

/* GRID FORM */
.modal-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

.full-width {
    grid-column: span 2;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group input,
.form-group select {
    padding: 12px;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    font-size: 15px;
    background: #f9fafb;
}

#userIdDisplay {
    background: #f1f5f9;
}

/* MODAL BUTTONS */
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 5px;
    margin-top: 30px;
}

.btn-save {
    background: #0b1e4d;
    color: #fff;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
}

.btn-save:hover { background: #102864; }

.btn-cancel {
    background: #d1d5db;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
}
.btn-cancel:hover { background: #c4c4c4; }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<?php require_once __DIR__.'/includes/footer.php'; ?>
