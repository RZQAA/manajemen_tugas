<?php
include "../models/m_user.php";

//membuat onjek dari kelas m_user
$user = new m_user();

//try catch berfungsi untuk mengatasi error
try{
    // untuk mengecek apakah ada aksi dari tombol
if (!empty($_GET['aksi'])) {

  //aksi tambah berasal dari tampilan v_tambah_data_user
    if ($_GET['aksi'] == "tambah") {

        // di dapat dari inputan user pada halaman v_tambah_data_user
    $id = $_POST['id_user'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $user->tambah_data($id, $nama, $username, $pass, $role);
    }
 } else {
     //memanggil fungsi tampildata yang ada di kelas m_user
        $tugasx = $tugas->tampil_data();
   }
} catch (Exception $e){
    echo $e->getMessage();
}


?>