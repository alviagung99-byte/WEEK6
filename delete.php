<?php
require_once "start.php";
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once "user.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userModel = new User();

    $id     = (int) $_POST['id'];
    $result = $userModel->delete($id);

    if ($result) {
        header("Location: index.php?success=Pengguna berhasil dihapus");
    } else {
        header("Location: index.php?error=Gagal menghapus pengguna");
    }
    exit;
}
?>