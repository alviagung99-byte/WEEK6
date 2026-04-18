<?php
session_start();

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "user.php";

    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $konfirmasi = trim($_POST['konfirmasi']);

    // Validasi
    if (empty($nama) || empty($email) || empty($password) || empty($konfirmasi)) {
        $error = "Semua field harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $konfirmasi) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } else {
        $user   = new User();
        $result = $user->register($nama, $email, $password);

        if ($result === "exists") {
            $error = "Email sudah terdaftar!";
        } elseif ($result === true) {
            $success = "Akun berhasil dibuat! Silakan login.";
        } else {
            $error = "Gagal membuat akun. Coba lagi!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - SmartEduInclusion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            min-height: 100vh;
            background: #7a8394;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-box {
            width: 400px;
            background: #ffffff;
            border-radius: 20px;
            padding: 36px 32px 28px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 14px;
            right: 18px;
            font-size: 22px;
            cursor: pointer;
            color: #64748b;
        }

        .close-btn:hover {
            color: #334155;
        }

        .modal-box h2 {
            text-align: center;
            color: #0f172a;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .subtitle {
            text-align: center;
            font-size: 14px;
            color: #64748b;
            margin-bottom: 24px;
            display: block;
        }

        .error-msg {
            background: #fee2e2;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            text-align: center;
        }

        .success-msg {
            background: #dcfce7;
            color: #166534;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            color: #475569;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            font-size: 14px;
            color: #334155;
            outline: none;
            transition: border 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 13px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
            margin-bottom: 16px;
        }

        .submit-btn:hover {
            background: #1e40af;
        }

        .footer-text {
            text-align: center;
            font-size: 14px;
            color: #475569;
        }

        .footer-text a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="modal-box">
        <span class="close-btn" onclick="window.location.href='login.php'">×</span>

        <h2>Daftar</h2>
        <span class="subtitle">Buat akun baru Anda</span>

        <?php if ($error): ?>
            <div class="error-msg">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-msg">✅ <?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap"
                    value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@email.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="Admin" <?= ($_POST['role'] ?? '') === 'Admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="Guru"  <?= ($_POST['role'] ?? '') === 'Guru'  ? 'selected' : '' ?>>Guru</option>
                    <option value="Orang Tua" <?= ($_POST['role'] ?? '') === 'Orang Tua' ? 'selected' : '' ?>>Orang Tua</option>
                    <option value="Siswa" <?= ($_POST['role'] ?? '') === 'Siswa' ? 'selected' : '' ?>>Siswa</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="submit-btn">Daftar</button>
        </form>

        <p class="footer-text">
            Sudah punya akun? <a href="login.php">Masuk</a>
        </p>
    </div>
</body>
</html>