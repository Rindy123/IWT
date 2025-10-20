<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}
$current = basename($_SERVER['PHP_SELF']); // current page filename
?>
<!doctype html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CareSys Admin</title>
<link rel="stylesheet" href="assets/css/styles.css">
<script src="assets/js/main.js" defer></script>
</head>
<body>
<header class="navbar">
  <div class="navbar-logo">CareSys</div>
  <nav class="navbar-links">
    <a href="dashboard.php" class="<?= $current=='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="elders.php" class="<?= $current=='elders.php'?'active':'' ?>">Elders</a>
    <a href="caregivers.php" class="<?= $current=='caregivers.php'?'active':'' ?>">Caregivers</a>
    <a href="appointments.php" class="<?= $current=='appointments.php'?'active':'' ?>">Appointments</a>
    <a href="reports.php" class="<?= $current=='reports.php'?'active':'' ?>">Reports</a>
  </nav>
  <div class="navbar-user">
    <span>👤 <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
    <a href="../api/auth.php" onclick="return logout(event)">Logout</a>
  </div>
</header>

<div class="main-content">
