<?php
include "m_koneksi.php";

class m_user
{


    function tampil_data(){

        $koneksi = new m_koneksi();
        $sql = "SELECT * FROM tugas";

        $query = mysqli_query($koneksi->koneksi, $sql); 

        if ($query ->num_rows>0) {
            while ($data = mysqli_fetch_object($query)) {
                $result[] = $data; 

            }
            return $result;

        } else {
            echo "tidak ada data";
        }

    }

    function tampil_data_by_id(){

    }

    function tambah_data($id_tugas, $nama_tugas, $deskripsi, $deadline){
        $koneksi = new m_koneksi();
        $sql = "INSERT INTO tugas VALUES ('$id_tugas', '$nama_tugas', '$deskripsi', '$deadline')";

        $query = mysqli_query($koneksi->koneksi, $sql);

        if ($query) {
            echo "<script>alert('data Berhasil Ditambahkan');window.location='../views/v_tampil_user.php' </script>";
        } else {
            echo "<script>alert('data gagal di tambahkan');window.location='../views/v_tampil_user.php' </script>";
        }
    }

    function ubah_data(){

    }

    function hapus_data(){

    }
}