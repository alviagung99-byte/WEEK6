<?php
session_start();

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "user.php";

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $user   = new User();
    $result = $user->login($email, $password);

    if ($result) {
        $_SESSION['user'] = $result;
        header("Location: index.php");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SmartEduInclusion</title>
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

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            font-size: 14px;
            color: #334155;
            outline: none;
            transition: border 0.2s;
        }

        .form-group input:focus {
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
        <span class="close-btn" onclick="closeModal()">×</span>

        <h2>Masuk</h2>
        <span class="subtitle">Silakan login ke akun Anda</span>

        <?php if ($error): ?>
            <div class="error-msg">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@email.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="********" required>
            </div>

            <button type="submit" class="submit-btn">Login</button>
        </form>

        <p class="footer-text">
            Belum punya akun? <a href="register.php">Daftar</a>
        </p>
    </div>

    <script>
        function closeModal() {
            window.location.href = "../../index.html";
        }
    </script>
</body>
</html>