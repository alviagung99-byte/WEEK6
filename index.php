<?php
require_once "start.php"; // start.php sudah handle session_start()

// Cek login - letakkan SEBELUM HTML apapun
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$name = $email = $password = "";
$namaErr = $emailErr = $passwordErr = $roleErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['name'])) {
        $name = $_POST['name'];
        if (empty($name)) {
            $namaErr = "Nama harus diisi!";
        } elseif (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $namaErr = "Hanya huruf dan spasi yang diperbolehkan!";
        }
    }

    if (isset($_POST['email'])) {
        $email = $_POST['email'];
        if (empty($email)) {
            $emailErr = "Email harus diisi!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Format email tidak valid!";
        }
    }

    if (isset($_POST['password'])) {
        $password = $_POST['password'];
        if (empty($password)) {
            $passwordErr = "Password Harus diisi!";
        } elseif (strlen($password) < 6) {
            $passwordErr = "Password harus minimal 6 karakter";
        } elseif (!preg_match("/[\W]/", $password)) {
            $passwordErr = "Password harus mengandung minimal 1 karakter spesial (!*#%$^@&)";
        }
    }

    if (empty($_POST['role']) || empty($_POST['status'])) {
        $roleErr = "Role dan status harus dipilih";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - SmartEdu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo">SmartEduInclusion</div>
            <div class="logo-subtitle">Admin Portal</div>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="#" class="nav-link active">
                        <i class="fas fa-users"></i>
                        Manajemen Pengguna
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <!-- ✅ Diperbaiki: arahkan ke logout.php di folder yang sama -->
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <h1 class="header-title">Manajemen Pengguna</h1>
            <div class="user-info">
                <div class="user-details">
                    <!-- ✅ Ambil nama dari session yang benar -->
                    <span class="user-name"><?= htmlspecialchars($_SESSION['user']['Nama'] ?? 'User') ?></span>
                    <span class="user-email"><?= htmlspecialchars($_SESSION['user']['Email'] ?? '') ?></span>
                </div>
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['user']['Nama'] ?? 'U', 0, 2)) ?>
                </div>
            </div>
        </header>

        <div class="content-wrapper">
            <div class="toolbar-container">
                <div class="action-buttons">
                    <button class="btn-dark" onclick="openAddModal()">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                    <button class="btn-dark" onclick="openEditModal()">
                        <i class="fas fa-pen"></i> Edit
                    </button>
                    <button class="btn-dark" onclick="openDeleteModal()">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>

            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th width="50px">ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php include 'read.php'; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Add -->
    <div class="modal" id="dataModalAdd">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Pengguna</h3>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="userForm" method="POST" action="insert.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" placeholder="Masukkan nama lengkap" required>
                        <span style="color:red"><?= $namaErr ?></span>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="contoh@email.com" required>
                        <span style="color:red"><?= $emailErr ?></span>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                        <span style="color:red"><?= $passwordErr ?></span>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" required>
                            <option value="">Pilih Role</option>
                            <option value="Admin">Admin</option>
                            <option value="Guru">Guru</option>
                            <option value="Orang Tua">Orang Tua</option>
                            <option value="Siswa">Siswa</option>
                        </select>
                        <span style="color:red"><?= $roleErr ?></span>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="fileToUpload" accept="image/*">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                        <input class="btn btn-primary" type="submit" value="Simpan">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal" id="dataModalEdit">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Pengguna</h3>
                <button class="modal-close" onclick="closeModalEdit()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="update.php">
                    <div class="form-group">
                        <label>ID</label>
                        <input type="text" name="id" placeholder="Masukkan ID Pengguna" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Baru</label>
                        <input type="text" name="name" placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="form-group">
                        <label>Email Baru</label>
                        <input type="email" name="email" placeholder="contoh@email.com">
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="">Pilih Role</option>
                            <option value="Admin">Admin</option>
                            <option value="Guru">Guru</option>
                            <option value="Orang Tua">Orang Tua</option>
                            <option value="Siswa">Siswa</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModalEdit()">Batal</button>
                        <input class="btn btn-primary" type="submit" value="Simpan">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Delete -->
    <div class="modal" id="dataModalDelete">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Hapus Pengguna</h3>
                <button class="modal-close" onclick="closeModalDelete()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="delete.php">
                    <div class="form-group">
                        <label>ID</label>
                        <input type="text" name="id" placeholder="Masukkan ID Pengguna" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModalDelete()">Batal</button>
                        <input class="btn btn-primary" type="submit" value="Hapus">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('dataModalAdd').classList.add('active');
        }
        function openEditModal() {
            document.getElementById('dataModalEdit').classList.add('active');
        }
        function openDeleteModal() {
            document.getElementById('dataModalDelete').classList.add('active');
        }
        function closeModal() {
            document.getElementById('dataModalAdd').classList.remove('active');
        }
        function closeModalEdit() {
            document.getElementById('dataModalEdit').classList.remove('active');
        }
        function closeModalDelete() {
            document.getElementById('dataModalDelete').classList.remove('active');
        }

        document.getElementById('dataModalAdd').addEventListener('click', (e) => {
            if (e.target.id === 'dataModalAdd') closeModal();
        });
        document.getElementById('dataModalEdit').addEventListener('click', (e) => {
            if (e.target.id === 'dataModalEdit') closeModalEdit();
        });
        document.getElementById('dataModalDelete').addEventListener('click', (e) => {
            if (e.target.id === 'dataModalDelete') closeModalDelete();
        });
    </script>
</body>
</html>