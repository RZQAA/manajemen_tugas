<?php
class Tugas {
    private $conn;
    private $table_name = "tugas";

    public $id_tugas;
    public $nama_tugas;
    public $deskripsi;
    public $deadline;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read All
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_tugas DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  (nama_tugas, deskripsi, deadline)
                  VALUES (:nama_tugas, :deskripsi, :deadline, )";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nama_tugas", $this->nama_tugas);
        $stmt->bindParam(":deskripsi", $this->deskripsi);
        $stmt->bindParam(":deadline", $this->deadline);


        return $stmt->execute();
    }

    // Delete
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_tugas = :id_tugas";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_tugas", $this->id_tugas);
        return $stmt->execute();
    }
}
?>
