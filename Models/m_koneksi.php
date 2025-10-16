<?php

class m_koneksi{

    private $host = "localhost", // di hp ganti menjadi 127.0.0.1
    $username = "root",
    $pass = "", //di hp pass nya root
    $db = "manajemen_tugas";

    public $koneksi;


    function __construct()
    {

//untuk menghubungkan file php dengan data base yang kita gunakan
        $this ->koneksi = mysqli_connect($this->host, $this->username, $this->pass, $this->db, ); //kalo di hp pake 3306

//mengecek properti koneksi berhasil atau gagal
        if ($this->koneksi){
          //  echo "koneksi ke data base .". $this->db . "berhasil";
//mengembalikan nilai true jika koneksi kedatabase berhasil
            return $this->koneksi;
        } else{
            //memunculkan pesan error jika konkesi ke data base gagal
            die("koneksi kedatabase gagal" . mysqli_connect_error()); 
        }
    }
}

$koneksi = new m_koneksi();

?>