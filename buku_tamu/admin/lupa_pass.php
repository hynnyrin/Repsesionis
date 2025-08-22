<?php
include '../koneksi.php';

$email_verified = false;
$email = "";
$success = "";
$error = "";

// Step 1: Cek email
if (isset($_POST['check_email'])) {
    $email = $_POST['email'];
    
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $email_verified = true;
    } else {
        $error = "Email tidak ditemukan!";
    }
}

// Step 2: Simpan password baru
if (isset($_POST['change_password'])) {
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password != $confirm_password) {
        $error = "Password dan konfirmasi tidak cocok!";
        $email_verified = true;
    } elseif (strlen($new_password) < 3) {
        $error = "Password minimal 3 karakter!";
        $email_verified = true;
    } else {
        // Simpan password tanpa hashing
        $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $new_password, $email);

        if ($stmt->execute()) {
            $success = "Password berhasil diubah. Silakan login kembali.";
        } else {
            $error = "Gagal mengubah password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lupa Password</title>
  <style>
    body {
      height: 100vh;
      background: linear-gradient(to right, #00c6ff, #0072ff);
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
    }

    .forgot-container {
      width: 420px;
      background: #ffffff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .forgot-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #0072ff;
    }

    .alert {
      padding: 10px;
      border-radius: 5px;
      text-align: center;
      margin-bottom: 15px;
    }

    .alert-danger {
      background: #f8d7da;
      color: #721c24;
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
    }

    input, button {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      background: #0072ff;
      color: white;
      border: none;
      cursor: pointer;
    }

    button:hover {
      background: #005bb5;
    }

    a {
      display: block;
      text-align: center;
      margin-top: 10px;
      text-decoration: none;
      color: #0072ff;
    }
  </style>
</head>
<body>
  <div class="forgot-container">
    <h2>Lupa Password</h2>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= $success ?></div>
      <a href="indeks.php">Kembali ke Login</a>
    <?php elseif (!$email_verified): ?>
      <form method="POST">
        <label>Masukkan Email</label>
        <input type="email" name="email" required>
        <button type="submit" name="check_email">Lanjut</button>
        <a href="indeks.php">Kembali ke Login</a>
      </form>
    <?php else: ?>
      <form method="POST">
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
        <label>Password Baru</label>
        <input type="password" name="new_password" required>
        
        <label>Konfirmasi Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="change_password">Simpan Password</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
