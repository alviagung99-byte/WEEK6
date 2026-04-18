<?php
require_once "start.php";
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once "user.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userModel = new User();

    $nama     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];
    $status   = $_POST['status'];
    $foto     = null;

    // Upload foto jika ada
    if (isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['error'] === 0) {
        $foto = $userModel->uploadFoto($_FILES['fileToUpload']);
    }

    $result = $userModel->create($nama, $email, $password, $role, $status, $foto);

    if ($result) {
        header("Location: index.php?success=Pengguna berhasil ditambahkan");
    } else {
        header("Location: index.php?error=Gagal menambahkan pengguna");
    }
    exit;
}
?>