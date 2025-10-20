<?php
// public/index.php
session_start();
if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>CareSys - Admin Login</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <main class="login-wrap">
    <h1>CareSys Admin Login</h1>
    <form id="loginForm">
      <label>Username<input name="username" required></label>
      <label>Password<input name="password" type="password" required></label>
      <button type="submit">Log in</button>
    </form>
    <div id="msg"></div>
  </main>
<script src="assets/js/main.js"></script>
</body>
</html>
