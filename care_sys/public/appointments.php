 <?php
session_start();
if (empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once __DIR__ . '/../api/db.php';
$appointments = $pdo->query("
    SELECT a.*, e.first_name AS elder_first, e.last_name AS elder_last, c.name AS caregiver_name
    FROM appointments a
    LEFT JOIN elders e ON a.elder_id = e.id
    LEFT JOIN caregivers c ON a.caregiver_id = c.id
    ORDER BY a.appointment_datetime DESC
")->fetchAll();
$elders = $pdo->query("SELECT id, first_name, last_name FROM elders ORDER BY first_name")->fetchAll();
$caregivers = $pdo->query("SELECT id, name FROM caregivers ORDER BY name")->fetchAll();
?>
<!doctype html>
<?php include 'includes/header.php'; ?>

<div class="header">
  <div>CareSys</div>
  <div><a href="dashboard.php">Dashboard</a></div>
</div>

<div class="container">
  <div class="card">
    <h2>Appointments</h2>
    <input class="table-search" placeholder="Search Appointment..." style="margin-bottom:10px;width:100%;padding:8px;">
    <table class="table">
      <thead><tr><th>Elder</th><th>Caregiver</th><th>Date & Time</th><th>Purpose</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($appointments as $a): ?>
        <tr>
          <td><?=htmlspecialchars($a['elder_first'].' '.$a['elder_last'])?></td>
          <td><?=htmlspecialchars($a['caregiver_name'])?></td>
          <td><?=htmlspecialchars($a['appointment_datetime'])?></td>
          <td><?=htmlspecialchars($a['purpose'])?></td>
          <td><?=htmlspecialchars($a['status'])?></td>
          <td class="actions">
            <form method="POST" action="../api/appointments_api.php" onsubmit="return confirm('Delete this appointment?');">
              <input type="hidden" name="_method" value="DELETE">
              <input type="hidden" name="id" value="<?= $a['id'] ?>">
              <button type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card" style="margin-top:20px;">
    <h3>Add Appointment</h3>
    <form action="../api/appointments_api.php" method="POST">
      <label>Elder
        <select name="elder_id" required>
          <option value="">-- Select Elder --</option>
          <?php foreach($elders as $e): ?>
            <option value="<?=$e['id']?>"><?=htmlspecialchars($e['first_name'].' '.$e['last_name'])?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Caregiver
        <select name="caregiver_id" required>
          <option value="">-- Select Caregiver --</option>
          <?php foreach($caregivers as $c): ?>
            <option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Date & Time <input type="datetime-local" name="appointment_datetime" required></label>
      <label>Purpose <input name="purpose" required></label>
      <label>Status
        <select name="status">
          <option>Scheduled</option>
          <option>Completed</option>
          <option>Cancelled</option>
        </select>
      </label>
      <button type="submit">Add Appointment</button>
    </form>
  </div>
</div>
<?php include 'includes/footer.php'; ?>

</body>
</html>
