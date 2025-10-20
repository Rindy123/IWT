 <?php include 'includes/header.php'; ?>
<?php
require_once __DIR__ . '/../api/db.php';
$caregivers = $pdo->query('SELECT * FROM caregivers ORDER BY created_at DESC')->fetchAll();
?>
<div class="card">
  <h2>Caregivers</h2>
  <input class="table-search" placeholder="Search Caregiver..." style="margin-bottom:10px;width:100%;padding:8px;">
  <table class="table" id="caregiversTable">
    <thead>
      <tr>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>License</th>
        <th>Notes</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($caregivers as $c): ?>
      <tr data-id="<?= $c['id'] ?>">
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['phone']) ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td><?= htmlspecialchars($c['license_number']) ?></td>
        <td><?= htmlspecialchars($c['notes']) ?></td>
        <td class="actions">
          <button class="edit-btn" 
                  data-id="<?= $c['id'] ?>"
                  data-name="<?= htmlspecialchars($c['name']) ?>"
                  data-phone="<?= htmlspecialchars($c['phone']) ?>"
                  data-email="<?= htmlspecialchars($c['email']) ?>"
                  data-license="<?= htmlspecialchars($c['license_number']) ?>"
                  data-notes="<?= htmlspecialchars($c['notes']) ?>">
            Edit
          </button>

          <form method="POST" action="../api/caregivers_api.php" style="display:inline;" onsubmit="return confirm('Delete this caregiver?');">
            <input type="hidden" name="_method" value="DELETE">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <button type="submit">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card" style="margin-top:20px;">
  <h3>Add Caregiver</h3>
  <form action="../api/caregivers_api.php" method="POST">
    <label>Name <input name="name" required></label>
    <label>Phone <input name="phone"></label>
    <label>Email <input type="email" name="email"></label>
    <label>License Number <input name="license_number"></label>
    <label>Notes <textarea name="notes"></textarea></label>
    <button type="submit">Add Caregiver</button>
  </form>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3>Edit Caregiver</h3>
    <form id="editForm">
      <input type="hidden" name="id" id="edit_id">
      <label>Name <input name="name" id="edit_name" required></label>
      <label>Phone <input name="phone" id="edit_phone"></label>
      <label>Email <input type="email" name="email" id="edit_email"></label>
      <label>License Number <input name="license_number" id="edit_license"></label>
      <label>Notes <textarea name="notes" id="edit_notes"></textarea></label>
      <button type="submit">Update</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
