<form action="proses_tambah_tugas.php" method="POST" style="margin-bottom: 30px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
  <h3>Tambah Tugas Baru</h3>

  <label for="judul">Judul Tugas:</label><br>
  <input type="text" id="judul" name="judul" required style="width: 100%; padding: 10px; margin-bottom: 10px;"><br>

  <label for="deskripsi">Deskripsi:</label><br>
  <textarea id="deskripsi" name="deskripsi" rows="4" required style="width: 100%; padding: 10px; margin-bottom: 10px;"></textarea><br>

  <label for="batas_waktu">Batas Waktu:</label><br>
  <input type="date" id="batas_waktu" name="batas_waktu" required style="width: 100%; padding: 10px; margin-bottom: 10px;"><br>

  <label for="status">Status:</label><br>
  <select id="status" name="status" style="width: 100%; padding: 10px; margin-bottom: 10px;">
    <option value="Belum">Belum</option>
    <option value="Selesai">Selesai</option>
  </select><br>

  <label for="id_user">ID User:</label><br>
  <input type="text" id="id_user" name="id_user" required style="width: 100%; padding: 10px; margin-bottom: 10px;"><br>

  <button type="submit" class="btn-tambah">Simpan</button>
</form>