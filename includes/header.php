<?php
require_once __DIR__ . '/config.php';
require_login();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>CSU Facilities & Maintenance</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="assets/img/logo-2025.png">

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- MAIN STYLESHEET -->
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- WRAPPING LAYOUT (CRITICAL) -->
<div class="layout">

    <!-- SIDEBAR -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- MAIN CONTENT AREA -->
    <main class="main">
