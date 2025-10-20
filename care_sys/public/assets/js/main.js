// ----- Edit Elder Modal Logic -----
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('edit-btn')) {
    const btn = e.target;
    const modal = document.getElementById('editModal');
    modal.style.display = 'flex';
    document.getElementById('edit_id').value = btn.dataset.id;
    document.getElementById('edit_first_name').value = btn.dataset.first;
    document.getElementById('edit_last_name').value = btn.dataset.last;
    document.getElementById('edit_dob').value = btn.dataset.dob;
    document.getElementById('edit_gender').value = btn.dataset.gender;
    document.getElementById('edit_phone').value = btn.dataset.phone;
    document.getElementById('edit_address').value = btn.dataset.address;
    document.getElementById('edit_notes').value = btn.dataset.notes;
  }
  if (e.target.classList.contains('close')) {
    document.getElementById('editModal').style.display = 'none';
  }
});

window.onclick = (e) => {
  const modal = document.getElementById('editModal');
  if (e.target === modal) modal.style.display = 'none';
};

// ----- Update form submission -----
const editForm = document.getElementById('editForm');
if (editForm) {
  editForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(editForm);
    const id = formData.get('id');
    const data = Object.fromEntries(formData.entries());
    const res = await fetch(`../api/elders_api.php?id=${id}`, {
      method: 'PUT',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: new URLSearchParams(data)
    });
    const result = await res.json();
    if (result.success) {
      alert('Elder updated successfully!');
      location.reload();
    } else {
      alert('Update failed.');
    }
  });
}
// ===== Dashboard Interactive View =====
document.querySelectorAll('.clickable-cards .stat-card').forEach(card => {
  card.addEventListener('click', async () => {
    const type = card.dataset.type;
    const title = type.charAt(0).toUpperCase() + type.slice(1);
    document.getElementById('data-title').textContent = title + ' List';
    document.getElementById('data-section').classList.remove('hidden');
    document.getElementById('data-content').innerHTML = '<p style="padding:20px;">Loading...</p>';

    try {
      const res = await fetch(`../api/${type}_api.php`);
      const data = await res.json();

      if (!data || data.length === 0) {
        document.getElementById('data-content').innerHTML = '<p style="padding:20px;">No data available.</p>';
        return;
      }

      // Build table dynamically
      let table = '<table class="table"><thead><tr>';
      Object.keys(data[0]).forEach(key => {
        table += `<th>${key.replace(/_/g, ' ')}</th>`;
      });
      table += '</tr></thead><tbody>';

      data.forEach(row => {
        table += '<tr>';
        Object.values(row).forEach(val => {
          table += `<td>${val !== null ? val : ''}</td>`;
        });
        table += '</tr>';
      });

      table += '</tbody></table>';
      document.getElementById('data-content').innerHTML = table;
    } catch (err) {
      document.getElementById('data-content').innerHTML = '<p style="padding:20px;color:red;">Error loading data.</p>';
    }
  });
});

document.getElementById('closeDataBtn')?.addEventListener('click', () => {
  document.getElementById('data-section').classList.add('hidden');
});

// assets/js/main.js
async function postJson(url, data) {
  const res = await fetch(url, {
    method: 'POST',
    headers: {'Accept':'application/json'},
    body: JSON.stringify(data)
  });
  return res.json();
}

document.addEventListener('DOMContentLoaded', () => {
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const username = loginForm.username.value.trim();
      const password = loginForm.password.value;
      const msg = document.getElementById('msg');
      msg.textContent = 'Logging in...';
      try {
        const res = await postJson('../api/auth.php', {username, password});
        if (res.success) {
          window.location = 'dashboard.php';
        } else {
          msg.textContent = res.message || 'Login failed';
        }
      } catch (err) {
        msg.textContent = 'Error connecting';
      }
    });

  }

});

// Search filter (works on all .table-search inputs)
document.addEventListener('keyup', (e) => {
  if (!e.target.matches('.table-search')) return;
  const val = e.target.value.toLowerCase();
  document.querySelectorAll('.table tbody tr').forEach(tr => {
    tr.style.display = tr.textContent.toLowerCase().includes(val) ? '' : 'none';
  });
});

