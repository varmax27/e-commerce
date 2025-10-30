<?php
// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Tangani POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? '';
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';

    // Cek jika data kosong
    if (empty($username) || empty($email) || empty($password)) {
        $error = "Semua field wajib diisi!";
    } else {
        // Simulasi cek ke database (contoh)
        // Ganti bagian ini dengan koneksi dan query ke database nyata
        if ($username == "admin" || $email == "admin@example.com") {
            $error = "Username atau email sudah digunakan!";
        } else {
            // Proses simpan user baru
            $success = "Registrasi berhasil!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Registrasi</title>
  <style>
    body {
      background: linear-gradient(to bottom right, #b24592, #f15f79);
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-box {
      background: #fff;
      padding: 24px 32px;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #111;
    }
    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0 16px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    .btn {
      width: 100%;
      padding: 10px;
      background: #2e1065;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .btn:hover {
      background: #4c1d95;
    }
    .message {
      text-align: center;
      margin-bottom: 10px;
      color: red;
    }
    .success {
      color: green;
    }
    .link {
      display: block;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <form method="POST" class="form-box">
    <h2>Form Registrasi</h2>

    <?php if (!empty($error)): ?>
      <div class="message"><?= htmlspecialchars($error) ?></div>
    <?php elseif (!empty($success)): ?>
      <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit" class="btn">Daftar</button>

    <a href="login.php" class="link">Sudah punya akun? Login</a>
  </form>
</body>
</html>
