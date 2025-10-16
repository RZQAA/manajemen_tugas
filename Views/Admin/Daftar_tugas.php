<?php
require_once '../../Models/m_koneksi.php';
require_once '../../Models/m_daftar_tugas.php';

$database = new m_koneksi();

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Tugas</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      background-color: #f4f6f7;
    }
    .sidebar {
      height: 100vh;
      width: 220px;
      background-color: #2c3e50;
      padding-top: 20px;
      position: fixed;
    }
    .sidebar a {
      padding: 15px 25px;
      text-decoration: none;
      font-size: 16px;
      color: #ecf0f1;
      display: block;
      transition: background 0.3s;
    }
    .sidebar a:hover { background-color: #34495e; }
    .sidebar a.active { background-color: #1abc9c; color: white; }

    .main {
      margin-left: 220px;
      padding: 40px;
      flex-grow: 1;
    }

    h2 { color: #2c3e50; margin-bottom: 20px; }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    th, td {
      text-align: left;
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
    }

    th { background-color: #1abc9c; color: white; }
    tr:hover { background-color: #f1f1f1; }

    .btn-tambah {
      background-color: #1abc9c;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
      margin-bottom: 20px;
      text-decoration: none;
      display: inline-block;
    }
    .btn-tambah:hover { background-color: #16a085; }
  </style>
</head>
<body>

  <div class="sidebar">
    <a href="home_admin.php">🏠 Dashboard</a>
    <a href="Daftar_tugas.php" class="active">📋 Daftar Tugas</a>
    <a href="nilai.php">💯 Nilai</a>
    <a href="#">Profile</a>
    <a href="#">🚪 Keluar</a>
  </div>

  <div class="main">
    <h2>Daftar Tugas</h2>
    <a href="tambah_tugas.php" class="btn-tambah">+ Tambah Tugas</a>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Judul</th>
          <th>Deskripsi</th>
          <th>Deadline</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
          <tr>
            <td><?= htmlspecialchars($row['id_tugas']) ?></td>
            <td><?= htmlspecialchars($row['nama_tugas']) ?></td>
            <td><?= htmlspecialchars($row['deskripsi']) ?></td>
            <td><?= htmlspecialchars($row['deadline']) ?></td>
            <td>
              <a href="edit_tugas.php?id=<?= $row['id_tugas'] ?>">✏️ Edit</a> |
              <a href="hapus_tugas.php?id=<?= $row['id_tugas'] ?>" onclick="return confirm('Yakin mau hapus tugas ini?')">🗑️ Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
