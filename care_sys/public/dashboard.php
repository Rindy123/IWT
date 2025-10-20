 <?php include 'includes/header.php'; ?>
<?php
require_once __DIR__ . '/../api/db.php';

$elderCount = $pdo->query('SELECT COUNT(*) FROM elders')->fetchColumn();
$careCount = $pdo->query('SELECT COUNT(*) FROM caregivers')->fetchColumn();
$appointCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_datetime >= NOW()")->fetchColumn();
?>
<div class="dashboard-container">
  <div class="dashboard-header">
    <h1>Welcome back, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?> 👋</h1>
<p><img src="assets/img/elderly_care_banner.jpg" style="width:100%;border-radius:10px;margin-top:10px;"></p>
  </div>

  <div class="stats-grid clickable-cards">
    <div class="stat-card" data-type="elders">
      <div class="stat-icon elder"><i class="fa-solid fa-user"></i></div>
      <div class="stat-info">
        <h3><?= $elderCount ?></h3>
        <p>Total Elders</p>
      </div>
    </div>

    <div class="stat-card" data-type="caregivers">
      <div class="stat-icon caregiver"><i class="fa-solid fa-user-nurse"></i></div>
      <div class="stat-info">
        <h3><?= $careCount ?></h3>
        <p>Total Caregivers</p>
      </div>
    </div>

    <div class="stat-card" data-type="appointments">
      <div class="stat-icon appointment"><i class="fa-solid fa-calendar-check"></i></div>
      <div class="stat-info">
        <h3><?= $appointCount ?></h3>
        <p>Upcoming Appointments</p>
      </div>
    </div>
  </div>

  <div id="data-section" class="data-section hidden">
    <div class="data-header">
      <h2 id="data-title">Data View</h2>
<button id="closeDataBtn" class="close-data-icon" title="Close">
  <i class="fa-solid fa-xmark"></i>
</button>
    </div>
    <div id="data-content" class="data-content">
      <p class="placeholder">Click a card above to view details.</p>
    </div>
  </div>

  <div class="banner-card">
    <h2>“Care with Compassion”</h2>
    <p>At CareSys, every senior deserves care, dignity, and attention.</p>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
