<?php include 'includes/header.php'; ?>
<?php
require_once __DIR__ . '/../api/db.php';

// Fetch counts
$elderCount = $pdo->query('SELECT COUNT(*) FROM elders')->fetchColumn();
$careCount = $pdo->query('SELECT COUNT(*) FROM caregivers')->fetchColumn();
$appCount = $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn();

// Default type to show
$type = isset($_GET['type']) ? $_GET['type'] : 'elders';
$data = [];

switch ($type) {
  case 'caregivers':
    $data = $pdo->query('SELECT * FROM caregivers ORDER BY id DESC')->fetchAll();
    break;
  case 'appointments':
    $data = $pdo->query('SELECT * FROM appointments ORDER BY appointment_datetime DESC')->fetchAll();
    break;
  default:
    $data = $pdo->query('SELECT * FROM elders ORDER BY id DESC')->fetchAll();
    break;
}
?>
<div class="dashboard-container">
  <div class="dashboard-header">
    <h1>Reports & Data Overview 📊</h1>
    <p>Generate and export reports of elders, caregivers, and appointments</p>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon elder"><i class="fa-solid fa-user"></i></div>
      <div class="stat-info"><h3><?= $elderCount ?></h3><p>Total Elders</p></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon caregiver"><i class="fa-solid fa-user-nurse"></i></div>
      <div class="stat-info"><h3><?= $careCount ?></h3><p>Total Caregivers</p></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon appointment"><i class="fa-solid fa-calendar-check"></i></div>
      <div class="stat-info"><h3><?= $appCount ?></h3><p>Total Appointments</p></div>
    </div>
  </div>

  <div class="quick-actions" style="margin-top:20px;">
    <h2>View & Export Reports</h2>
    <div class="action-buttons">
      <a href="?type=elders" class="action-btn blue"><i class="fa-solid fa-user"></i> Elders</a>
      <a href="?type=caregivers" class="action-btn green"><i class="fa-solid fa-user-nurse"></i> Caregivers</a>
      <a href="?type=appointments" class="action-btn orange"><i class="fa-solid fa-calendar-days"></i> Appointments</a>
    </div>
  </div>

  <div class="card" style="margin-top:20px;">
    <div class="report-header">
      <h3><?= ucfirst($type) ?> Report</h3>
      <form action="export_csv.php" method="GET">
        <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
        <button type="submit" class="export-btn"><i class="fa-solid fa-file-export"></i> Export to CSV</button>
      </form>
    </div>

    <div class="table-container">
      <table class="table">
        <thead>
          <?php if (!empty($data)): ?>
            <tr>
              <?php foreach (array_keys($data[0]) as $col): ?>
                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $col))) ?></th>
              <?php endforeach; ?>
            </tr>
          <?php endif; ?>
        </thead>
        <tbody>
          <?php foreach ($data as $row): ?>
            <tr>
              <?php foreach ($row as $val): ?>
                <td><?= htmlspecialchars($val) ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($data)): ?>
            <tr><td colspan="10" style="text-align:center;">No data available</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
