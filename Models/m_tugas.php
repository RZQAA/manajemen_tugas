<?php
include "m_koneksi.php";

class m_user {

    function tampil_data(){
        $koneksi = new m_koneksi();
        $sql = "SELECT * FROM tugas";
        $query = mysqli_query($koneksi->koneksi, $sql); 

        if ($query->num_rows > 0) {
            while ($data = mysqli_fetch_object($query)) {
                $result[] = $data; 
            }
            return $result;
        } else {
            return [];
        }
    }

    function tambah_data($id_tugas, $nama_tugas, $deskripsi, $deadline, $status_tugas){
        $koneksi = new m_koneksi();
        $sql = "INSERT INTO tugas (id_tugas, nama_tugas, deskripsi, deadline, status_tugas)
                VALUES ('$id_tugas', '$nama_tugas', '$deskripsi', '$deadline', '$status_tugas')";
        $query = mysqli_query($koneksi->koneksi, $sql);

        if ($query) {
            echo "<script>alert('Tugas berhasil ditambahkan');window.location='../views/Daftar_tugas.php'</script>";
        } else {
            echo "<script>alert('Tugas gagal ditambahkan');window.location='../views/Daftar_tugas.php'</script>";
        }
    }

    function ubah_data($id_tugas, $nama_tugas, $deskripsi, $deadline, $status_tugas){
        $koneksi = new m_koneksi();
        $sql = "UPDATE tugas SET 
                nama_tugas='$nama_tugas',
                deskripsi='$deskripsi',
                deadline='$deadline',
                status_tugas='$status_tugas'
                WHERE id_tugas='$id_tugas'";
        $query = mysqli_query($koneksi->koneksi, $sql);

        if ($query) {
            echo "<script>alert('Tugas berhasil diubah');window.location='../views/Daftar_tugas.php'</script>";
        } else {
            echo "<script>alert('Tugas gagal diubah');window.location='../views/Daftar_tugas.php'</script>";
        }
    }

    function hapus_data($id_tugas){
        $koneksi = new m_koneksi();
        $sql = "DELETE FROM tugas WHERE id_tugas='$id_tugas'";
        $query = mysqli_query($koneksi->koneksi, $sql);

        if ($query) {
            echo "<script>alert('Tugas berhasil dihapus');window.location='../views/Daftar_tugas.php'</script>";
        } else {
            echo "<script>alert('Tugas gagal dihapus');window.location='../views/Daftar_tugas.php'</script>";
        }
    }
}
?>
