<?php
session_start();
if (isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

require 'functions.php';

if (isset($_POST['login'])) {
    $login = login($_POST);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Abi Zen Store</title>
</head>
<body>
  <h3>Form Login - Abi Zen Store</h3>
  <?php if (isset($login['error'])) : ?>
    <p style="color: red; font-style: italic;"><?= htmlspecialchars($login['pesan']); ?></p>
  <?php endif; ?>

  <form action="" method="POST">
    <ul>
      <li>
        <label>Username :
          <input type="text" name="username" autofocus autocomplete="off" required>
        </label>
      </li>
      <li>
        <label>Password :
          <input type="password" name="password" required>
        </label>
      </li>
      <li>
        <button type="submit" name="login">Login</button>
      </li>
    </ul>
  </form>
  <p>Belum punya akun? <a href="registrasi.php">Tambah User Baru</a></p>
</body>
</html>
