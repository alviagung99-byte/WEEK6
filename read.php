<?php
require_once "user.php";

$userModel = new User();
$result    = $userModel->readAll();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        $id     = $row['id'];
        $nama   = htmlspecialchars($row['Nama']);
        $email  = htmlspecialchars($row['Email']);
        $role   = htmlspecialchars($row['Role']);
        $status = $row['Status'] == 1
            ? '<span class="badge active">Aktif</span>'
            : '<span class="badge inactive">Nonaktif</span>';

        echo "
        <tr>
            <td>{$id}</td>
            <td>{$nama}</td>
            <td>{$email}</td>
            <td>{$role}</td>
            <td>{$status}</td>
        </tr>";
    }
} else {
    echo "<tr>
            <td colspan='5' style='text-align:center;color:#94a3b8;padding:40px;'>
                Tidak ada data pengguna.
            </td>
          </tr>";
}
?>