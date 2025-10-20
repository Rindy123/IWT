 <?php include 'includes/header.php'; ?>
<?php
require_once __DIR__ . '/../api/db.php';
$elders = $pdo->query('SELECT * FROM elders ORDER BY created_at DESC')->fetchAll();
?>
<div class="card">
  <h2>Elders</h2>
  <input class="table-search" placeholder="Search Elder..." style="margin-bottom:10px;width:100%;padding:8px;">

  <table class="table" id="eldersTable">
    <thead>
      <tr>
        <th>Photo</th>
        <th>Name</th>
        <th>DOB</th>
        <th>Gender</th>
        <th>Phone</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($elders as $e): ?>
      <tr data-id="<?= $e['id'] ?>">
        <td>
          <?php if(!empty($e['photo'])): ?>
            <img src="<?= htmlspecialchars($e['photo']) ?>" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
          <?php else: ?>
            <span>No Photo</span>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($e['first_name'].' '.$e['last_name']) ?></td>
        <td><?= htmlspecialchars($e['dob']) ?></td>
        <td><?= htmlspecialchars($e['gender']) ?></td>
        <td><?= htmlspecialchars($e['contact_phone']) ?></td>
        <td class="actions">
          <button class="edit-btn" 
                  data-id="<?= $e['id'] ?>"
                  data-first="<?= htmlspecialchars($e['first_name']) ?>"
                  data-last="<?= htmlspecialchars($e['last_name']) ?>"
                  data-dob="<?= htmlspecialchars($e['dob']) ?>"
                  data-gender="<?= htmlspecialchars($e['gender']) ?>"
                  data-phone="<?= htmlspecialchars($e['contact_phone']) ?>"
                  data-address="<?= htmlspecialchars($e['address']) ?>"
                  data-notes="<?= htmlspecialchars($e['medical_notes']) ?>">
            Edit
          </button>

          <form method="POST" action="../api/elders_api.php" style="display:inline;" onsubmit="return confirm('Delete this elder?');">
            <input type="hidden" name="_method" value="DELETE">
            <input type="hidden" name="id" value="<?= $e['id'] ?>">
            <button type="submit">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card" style="margin-top:20px;">
  <h3>Add New Elder</h3>
  <form action="../api/elders_api.php" method="POST" enctype="multipart/form-data">
    <label>First name <input name="first_name" required></label>
    <label>Last name <input name="last_name"></label>
    <label>Date of Birth <input type="date" name="dob"></label>
    <label>Gender
      <select name="gender">
        <option>Male</option><option>Female</option><option>Other</option>
      </select>
    </label>
    <label>Phone <input name="contact_phone"></label>
    <label>Address <textarea name="address"></textarea></label>
    <label>Medical notes <textarea name="medical_notes"></textarea></label>
    <label>Photo <input type="file" name="photo" accept="image/*"></label>
    <button type="submit">Add Elder</button>
  </form>
</div>

<!-- Modal for Edit Elder -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3>Edit Elder</h3>
    <form id="editForm">
      <input type="hidden" name="id" id="edit_id">
      <label>First name <input name="first_name" id="edit_first_name" required></label>
      <label>Last name <input name="last_name" id="edit_last_name"></label>
      <label>Date of Birth <input type="date" name="dob" id="edit_dob"></label>
      <label>Gender
        <select name="gender" id="edit_gender">
          <option>Male</option><option>Female</option><option>Other</option>
        </select>
      </label>
      <label>Phone <input name="contact_phone" id="edit_phone"></label>
      <label>Address <textarea name="address" id="edit_address"></textarea></label>
      <label>Medical notes <textarea name="medical_notes" id="edit_notes"></textarea></label>
      <button type="submit">Update</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
