</div> <!-- end .main-content -->

<footer class="footer">
  <p>© <?= date('Y') ?> CareSys | Elderly Care Management System</p>
</footer>

<script>
async function logout(e){
  e.preventDefault();
  await fetch('../api/auth.php',{method:'DELETE'});
  window.location='index.php';
}
</script>
</body>
</html>
