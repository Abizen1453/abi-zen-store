<?php
require 'functions.php';

if (isset($_POST['registrasi'])) {
    if (registrasi($_POST) > 0) {
        echo "<script>
            alert('User baru berhasil ditambahkan. Silakan login!');
            document.location.href = 'login.php';
        </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi - Abi Zen Store</title>
</head>
<body>
  <h3>Form Registrasi - Abi Zen Store</h3>
  <form action="" method="POST">
    <ul>
      <li>
        <label>Username :
          <input type="text" name="username" autofocus autocomplete="off" required>
        </label>
      </li>
      <li>
        <label>Password :
          <input type="password" name="password1" required>
        </label>
      </li>
      <li>
        <label>Konfirmasi Password :
          <input type="password" name="password2" required>
        </label>
      </li>
      <li>
        <button type="submit" name="registrasi">Registrasi</button>
      </li>
    </ul>
  </form>
  <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</body>
</html>
