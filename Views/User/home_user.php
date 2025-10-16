<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Tugas</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
    }

    /* Navbar Vertikal */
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
      padding: 20px;
      flex-grow: 1;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <a href="Home_user.php" class="active">🏠 Dashboard</a>
    <a href="Daftar_tugas.php" >📋 Daftar Tugas</a>
    <a href="nilai.php">💯 Nilai</a>
    <a href="#">⚙ Profile</a>
    <a href="#">🚪 Keluar</a>
  </div>

  <div class="main">
    <h1>Selamat datang di Manajemen Tugas</h1>
    <p>Silakan pilih menu di sebelah kiri untuk memulai.</p>
  </div>

</body>
</html>