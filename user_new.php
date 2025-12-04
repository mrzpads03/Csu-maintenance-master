<?php
require_once __DIR__ . '/includes/header.php';
require_login();
require_role(['admin']);
?>

<style>
/* --- PAGE HEADER --- */
.page-head {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px 30px;
}
.page-head img {
    width: 45px;
}
.page-head .h1 {
    font-size: 1.4rem;
    font-weight: 700;
}

/* --- FORM CONTAINER --- */
.form-wrapper {
    background: #ffffff;
    padding: 30px 50px;
    border-radius: 50px;
    width: 90%;
    margin: 0 auto;
    margin-top: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/* --- TWO COLUMN GRID --- */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px 50px;
    margin-top: 20px;
}

.form-grid label {
    font-weight: 600;
    color: #333;
}

input, select {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #d4d4d4;
    font-size: 15px;
}

/* --- BUTTONS --- */
.btn-save {
    background: #0d2b59;
    color: white;
    border: none;
    padding: 10px 26px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
}

.btn-cancel {
    background: #e6e6e6;
    padding: 10px 26px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    margin-left: 10px;
}

.button-row {
    margin-top: 25px;
}
</style>

<div class="page-head">
    <img src="assets/img/logo-2025.png" alt="">
    <div>
        <div class="h1">Add New User</div>
        <div style="color:#64748b">Fill out details below</div>
    </div>
</div>

<div class="form-wrapper">
  <form method="post" action="user_create.php">

    <div class="form-grid">
        <div>
            <label>Name</label>
            <input type="text" name="name" required>
        </div>

        <div>
            <label>Username</label>
            <input type="text" name="email" required>
        </div>

        <div>
            <label>Role</label>
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="lead_maintenance">Lead Maintenance</option>
                <option value="technician">Technician</option>
            </select>
        </div>

        <div>
            <label>Skills</label>
            <input type="text" name="skills" placeholder="">
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
        </div>
    </div>

    <div class="button-row">
        <button class="btn-save">Save User</button>
        <button type="button" class="btn-cancel" onclick="window.location='manage_users.php'">Cancel</button>
    </div>

  </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
