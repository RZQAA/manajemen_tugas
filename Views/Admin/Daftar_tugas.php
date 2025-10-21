<?php
require_once '../../models/m_tugas.php';
$user = new m_user();
$data_tugas = $user->tampil_data();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">

  <title>Daftar Tugas</title>
  <link rel="stylesheet" href="../../Assets/daftar_tugas.css">
</head>
<body>

  <div class="sidebar">
    <a href="home_admin.php" class="active">🏠 Dashboard</a>
    <a href="Daftar_tugas.php">📋 Daftar tugas</a>
    <a href="nilai.php">💯 Nilai</a>
    <a href="#">⚙ Profile</a>
    <a href="#">🚪 Keluar</a>
  </div>

  <div class="main">
    <h2>Daftar Tugas</h2>
    <a href="v_tambah_tugas.php" class="btn">+ Tambah Tugas</a>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Judul</th>
          <th>Deskripsi</th>
          <th>Deadline</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($data_tugas)): ?>
          <?php foreach ($data_tugas as $row): ?>
            <tr>
              <td><?= $row->id_tugas ?></td>
              <td><?= $row->nama_tugas ?></td>
              <td><?= $row->deskripsi ?></td>
              <td><?= $row->deadline ?></td>
              <td><?= $row->status_tugas ?></td>
              <td>
                <a href="v_edit_tugas.php?id=<?= $row->id_tugas ?>">✏️ Edit</a> |
                <a href="../controllers/c_tugas.php?aksi=hapus&id=<?= $row->id_tugas ?>" onclick="return confirm('Yakin mau hapus?')">🗑️ Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" style="text-align:center;">Belum ada tugas</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
