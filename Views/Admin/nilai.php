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

    /* Sidebar */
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

    .sidebar a:hover {
      background-color: #34495e;
    }

    .sidebar a.active {
      background-color: #1abc9c;
      color: white;
    }

    /* Konten utama */
    .main {
      margin-left: 220px;
      padding: 40px;
      flex-grow: 1;
    }

    h2 {
      color: #2c3e50;
      margin-bottom: 20px;
    }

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

    th {
      background-color: #1abc9c;
      color: white;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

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

    .btn-tambah:hover {
      background-color: #16a085;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <a href="home_admin.php">🏠 Dashboard</a>
    <a href="Daftar_tugas.php">📋 Daftar Tugas</a>
    <a href="nilai.php" class="active">💯 Nilai</a>
    <a href="#">⚙ Profile</a>
    <a href="#">🚪 Keluar</a>
  </div>

  <div class="main">
    <h2>Nilai</h2>

    <a href="nilai.php" class="btn-tambah">+ nilai</a>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Judul Tugas</th>
          <th>Deskripsi</th>
          <th>Batas Waktu</th>
          <th>Status</th>
          <th>ID User</th>
          <th>Nilai</th>
        </tr>
      </thead>
      <tbody>
        <!-- Data dari database ditampilkan di sini -->
        <tr>
          <td>1</td>
          <td>Tugas PJOK</td>
          <td>Buat laporan hasil observasi gerak dasar.</td>
          <td>2025-10-15</td>
          <td>Belum</td>
          <td>001</td>
          <td>
            
          </td>
        </tr>
      </tbody>
    </table>
  </div>

</body>
</html>