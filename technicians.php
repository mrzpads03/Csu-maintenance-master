<?php
require_once __DIR__.'/includes/header.php';
require_login();
require_role(['lead_maintenance']);

$techs = $pdo->query("
    SELECT id, name, username, skills
    FROM users
    WHERE role='technician'
    ORDER BY name ASC
")->fetchAll();
?>

<style>
/* GRID - 3 CARDS PER ROW */
.tech-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-top: 20px;
}

/* CARD */
.tech-card {
    background: #ffffff;
    border: 2px solid #d1d5db;
    padding: 22px;
    border-radius: 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    transition: 0.2s ease-in-out;
}

/* HOVER EFFECT */
.tech-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 18px rgba(0,0,0,0.12);
}

/* AVATAR + TEXT */
.tech-top {
    display: flex;
    gap: 18px;
    margin-bottom: 14px;
    align-items: center;
}

/* Avatar */
.tech-avatar {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    object-fit: cover;
}

/* Name + Details */
.tech-name {
    font-size: 19px;
    font-weight: 800;
    margin-bottom: 6px;
}

.tech-detail {
    font-size: 14px;
    margin: 2px 0;
    color: #555;
}

/* ASSIGN BUTTON */
.btn-assign {
    width: 100%;
    text-align: center;
    padding: 10px 0;
    background: #0b1e4d;
    color: white !important;
    border-radius: 10px;
    font-weight: 700;
    margin-top: 10px;
    text-decoration: none;
}
</style>

<!-- HEADER -->
<div class="page-head card">
    <img src="assets/img/logo-2025.png" class="page-logo">

    <div>
        <div class="page-title">Manage Technicians</div>
        <div class="page-sub">View technician details and assign tasks.</div>
    </div>

    <a class="btn blue assign-btn" href="assign_task.php">+ Assign Task</a>
</div>

<!-- TECHNICIAN CARDS GRID -->
<div class="tech-grid">

<?php foreach ($techs as $t): ?>
    <div class="tech-card">

        <div class="tech-top">
            <img src="assets/img/avatar.png" class="tech-avatar">

            <div>
                <div class="tech-name"><?= htmlspecialchars($t['name']) ?></div>

                <div class="tech-detail"><strong>ID:</strong> <?= + $t['id'] ?></div>
                <div class="tech-detail"><strong>Username:</strong> <?= htmlspecialchars($t['username']) ?></div>
                <div class="tech-detail"><strong>Skills:</strong> <?= htmlspecialchars($t['skills']) ?></div>
            </div>
        </div>

        <a href="assign_task.php?tech=<?= $t['id'] ?>" class="btn-assign">
            Assign Task
        </a>
    </div>
<?php endforeach; ?>

</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>
